<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\Project;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutDeprecationHandling();
    }

    public function test_database_seeders_run_cleanly_and_are_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('settings', ['key' => 'site_name']);
        $this->assertDatabaseHas('statistics', ['key' => 'active_members']);
        $this->assertDatabaseCount('banners', 3);
    }

    public function test_public_web_pages_return_successful_responses(): void
    {
        $this->seed(DatabaseSeeder::class);

        $routes = [
            '/',
            '/tentang',
            '/tentang/visi-misi',
            '/tentang/struktur-organisasi',
            '/tentang/sejarah',
            '/event',
            '/program-kerja',
            '/program-kerja/dokumentasi',
            '/hasil-project',
            '/berita',
            '/galeri',
            '/prestasi',
            '/kontak',
            '/cari?q=workshop',
            '/sitemap.xml',
            '/robots.txt',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_project_category_filter_and_public_api_endpoints_work(): void
    {
        $webCat = Category::create([
            'name' => 'Web App',
            'slug' => 'web-app',
            'type' => 'project',
            'is_active' => true,
        ]);

        $iotCat = Category::create([
            'name' => 'IoT System',
            'slug' => 'iot-system',
            'type' => 'project',
            'is_active' => true,
        ]);

        Project::create([
            'category_id' => $webCat->id,
            'title' => 'Portal Akademik Web',
            'description' => 'Sistem informasi akademik modern.',
            'status' => 'completed',
            'is_active' => true,
            'order' => 1,
        ]);

        Project::create([
            'category_id' => $iotCat->id,
            'title' => 'Smart Hydroponics IoT',
            'description' => 'Monitoring nutrisi hidroponik.',
            'status' => 'completed',
            'is_active' => true,
            'order' => 2,
        ]);

        $this->get('/hasil-project?category=web-app')
            ->assertStatus(200)
            ->assertSee('Portal Akademik Web')
            ->assertDontSee('Smart Hydroponics IoT');

        $this->getJson('/api/health')->assertOk()->assertJsonPath('status', 'ok');
        $this->getJson('/api/v1/projects')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/v1/news')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/v1/programs')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/v1/events')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/v1/prestasi')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/v1/statistics')->assertOk()->assertJsonPath('success', true);
    }

    public function test_event_registration_creates_ticket(): void
    {
        $event = Event::create([
            'title' => 'Workshop Clean Code Laravel',
            'slug' => 'workshop-clean-code-laravel',
            'type' => 'workshop',
            'status' => 'open',
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(7)->addHours(4),
            'registration_open' => now()->subDay(),
            'registration_close' => now()->addDays(5),
            'max_participants' => 20,
            'is_free' => true,
            'is_active' => true,
        ]);

        $response = $this->post("/event/{$event->slug}/daftar", [
            'name' => 'Mahasiswa Uji',
            'email' => 'mahasiswa@example.com',
            'phone' => '081234567890',
            'student_id' => '20240001',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'email' => 'mahasiswa@example.com',
        ]);
    }

    public function test_webhook_endpoints_enforce_api_key_and_sync_entities(): void
    {
        config(['himasikom.portal.api_key' => 'test-secret-webhook-key']);

        // Reject missing or wrong API key
        $this->postJson('/api/webhook/news/sync', [])->assertStatus(401);
        $this->withHeaders(['X-API-Key' => 'wrong-key'])
            ->postJson('/api/webhook/news/sync', [])
            ->assertStatus(401);

        // Sync news using legacy portal payload fields (author & is_published)
        $this->withHeaders(['X-API-Key' => 'test-secret-webhook-key'])
            ->postJson('/api/webhook/news/sync', [
                'action' => 'create',
                'payload' => [
                    'portal_id' => 101,
                    'title' => 'Berita Sinkronisasi Portal',
                    'content' => '<p>Konten berita dari portal admin.</p>',
                    'author' => 'Humas HIMASIKOM',
                    'is_published' => true,
                ],
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('news', [
            'portal_id' => 101,
            'author_name' => 'Humas HIMASIKOM',
            'status' => 'published',
        ]);

        // Delete news via /news/delete
        $this->withHeaders(['X-API-Key' => 'test-secret-webhook-key'])
            ->postJson('/api/webhook/news/delete', ['portal_id' => 101])
            ->assertOk();

        $this->assertSoftDeleted('news', ['portal_id' => 101]);

        // Sync project, banner, statistics, and settings
        $this->withHeaders(['X-API-Key' => 'test-secret-webhook-key'])
            ->postJson('/api/webhook/projects/sync', [
                'action' => 'create',
                'payload' => [
                    'portal_id' => 202,
                    'title' => 'Project Portal Sync',
                    'description' => 'Deskripsi singkat project.',
                ],
            ])
            ->assertOk();

        $this->withHeaders(['X-API-Key' => 'test-secret-webhook-key'])
            ->postJson('/api/webhook/banners/sync', [
                'action' => 'create',
                'payload' => [
                    'portal_id' => 303,
                    'title' => 'Banner Sync',
                ],
            ])
            ->assertOk();

        $this->withHeaders(['X-API-Key' => 'test-secret-webhook-key'])
            ->postJson('/api/webhook/statistics/sync', [
                'action' => 'create',
                'payload' => [
                    'portal_id' => 404,
                    'key' => 'alumni_network',
                    'label' => 'Jejaring Alumni',
                    'value' => '500',
                    'unit' => '+',
                ],
            ])
            ->assertOk();

        $this->withHeaders(['X-API-Key' => 'test-secret-webhook-key'])
            ->postJson('/api/webhook/settings/sync', [
                'settings' => [
                    'active_period' => '2026/2027',
                ],
            ])
            ->assertOk();

        $this->assertDatabaseHas('projects', ['portal_id' => 202]);
        $this->assertDatabaseHas('banners', ['portal_id' => 303]);
        $this->assertDatabaseHas('statistics', ['key' => 'alumni_network', 'portal_id' => 404]);
        $this->assertDatabaseHas('settings', ['key' => 'active_period', 'value' => '2026/2027']);
    }

    public function test_cloudinary_storage_driver_uploads_resolves_urls_and_deletes(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            'https://api.cloudinary.com/v1_1/demo-cloud/*' => \Illuminate\Support\Facades\Http::response(['result' => 'ok'], 200),
        ]);

        config([
            'filesystems.disks.cloudinary_test' => [
                'driver'     => 'cloudinary',
                'cloud_name' => 'demo-cloud',
                'api_key'    => '123456789',
                'api_secret' => 'my-secret-key',
                'folder'     => 'himasikom_profile',
            ],
        ]);

        $disk = \Illuminate\Support\Facades\Storage::disk('cloudinary_test');
        $disk->put('uploads/news/banner.jpg', 'fake-jpeg-bytes');

        $this->assertSame(
            'https://res.cloudinary.com/demo-cloud/image/upload/himasikom_profile/uploads/news/banner.jpg',
            $disk->url('uploads/news/banner.jpg')
        );

        $disk->delete('uploads/news/banner.jpg');

        \Illuminate\Support\Facades\Http::assertSentCount(2);
    }
}
