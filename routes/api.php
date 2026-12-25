<?php

use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Portal Integration & Public Content API
|--------------------------------------------------------------------------
*/

// Health check
Route::get('/health', [ContentController::class, 'health'])->name('api.health');

// ── Portal Webhook (requires X-API-Key header) ─────────────────────────────
Route::middleware(['api.key'])->prefix('webhook')->name('api.webhook.')->group(function () {
    Route::post('/news/sync', [WebhookController::class, 'syncNews'])->name('news.sync');
    Route::post('/news/delete', [WebhookController::class, 'deleteNews'])->name('news.delete');
    Route::post('/projects/sync', [WebhookController::class, 'syncProjects'])->name('projects.sync');
    Route::post('/programs/sync', [WebhookController::class, 'syncPrograms'])->name('programs.sync');
    Route::post('/gallery/sync', [WebhookController::class, 'syncGallery'])->name('gallery.sync');
    Route::post('/team/sync', [WebhookController::class, 'syncTeam'])->name('team.sync');
    Route::post('/banners/sync', [WebhookController::class, 'syncBanners'])->name('banners.sync');
    Route::post('/settings/sync', [WebhookController::class, 'syncSettings'])->name('settings.sync');
    Route::post('/statistics/sync', [WebhookController::class, 'syncStatistics'])->name('statistics.sync');
    Route::post('/events/sync', [WebhookController::class, 'syncEvents'])->name('events.sync');
    Route::post('/prestasi/sync', [WebhookController::class, 'syncPrestasi'])->name('prestasi.sync');
});

// ── Public API (no auth, read-only, cached) ────────────────────────────────
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/news', [ContentController::class, 'news'])->name('news');
    Route::get('/news/{slug}', [ContentController::class, 'newsShow'])->name('news.show');
    Route::get('/projects', [ContentController::class, 'projects'])->name('projects');
    Route::get('/programs', [ContentController::class, 'programs'])->name('programs');
    Route::get('/events', [ContentController::class, 'events'])->name('events');
    Route::get('/prestasi', [ContentController::class, 'prestasi'])->name('prestasi');
    Route::get('/statistics', [ContentController::class, 'statistics'])->name('statistics');
});
