<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Prestasi;
use App\Models\Program;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Statistic;
use App\Models\TeamMember;
use Illuminate\Cache\TaggableStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function syncNews(Request $request): JsonResponse
    {
        return $this->syncEntity(
            request: $request,
            modelClass: News::class,
            entityLabel: 'News',
            cacheKeys: ['news.categories', 'news.pinned', 'api_news_1'],
            transform: function (array $payload): array {
                if (isset($payload['author']) && !isset($payload['author_name'])) {
                    $payload['author_name'] = $payload['author'];
                }

                if (!isset($payload['status']) && array_key_exists('is_published', $payload)) {
                    $payload['status'] = $payload['is_published'] ? 'published' : 'draft';
                }

                if (isset($payload['tags']) && !isset($payload['meta_keywords'])) {
                    $payload['meta_keywords'] = is_array($payload['tags'])
                        ? implode(', ', $payload['tags'])
                        : $payload['tags'];
                }

                if (($payload['status'] ?? null) === 'published' && empty($payload['published_at'])) {
                    $payload['published_at'] = now();
                }

                return $payload;
            }
        );
    }

    public function deleteNews(Request $request): JsonResponse
    {
        try {
            $portalId = $request->input('portal_id', $request->input('payload.portal_id'));

            if (!is_numeric($portalId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'The portal_id field is required.',
                ], 422);
            }

            News::where('portal_id', (int) $portalId)->delete();

            $this->flushCaches(['news.categories', 'news.pinned', 'api_news_1']);

            Log::info('News deleted from portal', ['portal_id' => (int) $portalId]);

            return response()->json(['success' => true, 'message' => 'News deleted successfully']);
        } catch (\Throwable $e) {
            Log::error('News delete failed', ['error' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function syncProjects(Request $request): JsonResponse
    {
        return $this->syncEntity($request, Project::class, 'Project', ['featured_projects', 'api_projects_1']);
    }

    public function syncPrograms(Request $request): JsonResponse
    {
        return $this->syncEntity($request, Program::class, 'Program', ['program_categories', 'api_programs_1']);
    }

    public function syncGallery(Request $request): JsonResponse
    {
        return $this->syncEntity($request, Gallery::class, 'Gallery', ['latest_gallery']);
    }

    public function syncTeam(Request $request): JsonResponse
    {
        return $this->syncEntity($request, TeamMember::class, 'Team', ['team_by_period', 'team_structure']);
    }

    public function syncBanners(Request $request): JsonResponse
    {
        return $this->syncEntity($request, Banner::class, 'Banners', ['active_banners']);
    }

    public function syncEvents(Request $request): JsonResponse
    {
        return $this->syncEntity($request, Event::class, 'Event', ['api_events_1']);
    }

    public function syncPrestasi(Request $request): JsonResponse
    {
        return $this->syncEntity($request, Prestasi::class, 'Prestasi', ['api_prestasi_1']);
    }

    public function syncSettings(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'settings' => ['required', 'array'],
            ]);

            DB::transaction(function () use ($validated) {
                foreach ($validated['settings'] as $key => $value) {
                    Setting::setValue((string) $key, $value);
                }
            });

            $this->flushCaches(['settings.all', 'settings_public']);

            return response()->json(['success' => true, 'message' => 'Settings synced successfully']);
        } catch (\Throwable $e) {
            Log::error('Settings sync failed', ['error' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function syncStatistics(Request $request): JsonResponse
    {
        return $this->syncEntity(
            request: $request,
            modelClass: Statistic::class,
            entityLabel: 'Statistics',
            cacheKeys: ['statistics', 'api_statistics'],
            uniqueBy: fn (array $payload): array => !empty($payload['key'])
                ? ['key' => $payload['key']]
                : ['portal_id' => $payload['portal_id']]
        );
    }

    /**
     * Generic transactional upsert/delete handler for portal webhook payloads.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<int, string>   $cacheKeys
     */
    private function syncEntity(
        Request $request,
        string $modelClass,
        string $entityLabel,
        array $cacheKeys = [],
        ?\Closure $transform = null,
        ?\Closure $uniqueBy = null
    ): JsonResponse {
        try {
            $validated = $request->validate([
                'action' => ['required', 'in:create,update,delete'],
                'payload' => ['required', 'array'],
                'payload.portal_id' => ['required', 'integer'],
            ]);

            $rawPayload = (array) $request->input('payload', []);
            $rawPayload['portal_id'] = (int) $validated['payload']['portal_id'];
            $action = $validated['action'];

            DB::transaction(function () use ($action, $rawPayload, $modelClass, $transform, $uniqueBy) {
                /** @var Model $instance */
                $instance = new $modelClass();
                $payload = $transform ? $transform($rawPayload) : $rawPayload;
                $identifier = $uniqueBy ? $uniqueBy($payload) : ['portal_id' => $payload['portal_id']];

                if ($action === 'delete') {
                    $modelClass::query()->where($identifier)->delete();
                    return;
                }

                $attributes = Arr::only($payload, $instance->getFillable());
                $attributes['portal_id'] = $payload['portal_id'];

                $modelClass::query()->updateOrCreate($identifier, $attributes);
            });

            $this->flushCaches($cacheKeys);

            Log::info("{$entityLabel} synced from portal", [
                'action' => $action,
                'portal_id' => $rawPayload['portal_id'],
            ]);

            return response()->json([
                'success' => true,
                'message' => "{$entityLabel} synced successfully",
            ]);
        } catch (\Throwable $e) {
            Log::error("{$entityLabel} sync failed", ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Flush shared homepage/sitemap caches and specific module cache keys safely.
     *
     * @param  array<int, string>  $keys
     */
    private function flushCaches(array $keys = []): void
    {
        if (Cache::getStore() instanceof TaggableStore) {
            Cache::tags(['news'])->flush();
        }

        $allKeys = array_unique(array_merge([
            'homepage.data',
            'sitemap.data',
        ], $keys));

        foreach ($allKeys as $key) {
            Cache::forget($key);
        }
    }
}
