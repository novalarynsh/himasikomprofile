<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\ProjectController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\PrestasiController;
use App\Http\Controllers\Public\ProgramController;

/*
|--------------------------------------------------------------------------
| HIMASIKOM Profile - Web Routes
|--------------------------------------------------------------------------
| Route naming convention: himasikom.{page}.{action}
| All routes use clean, SEO-friendly URLs
|--------------------------------------------------------------------------
*/

// ── Homepage ───────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// ── About / Tentang Instansi ───────────────────────────────────────────────
Route::prefix('tentang')->name('about.')->group(function () {
    Route::get('/', [AboutController::class, 'index'])
        ->name('index');
    Route::get('/visi-misi', [AboutController::class, 'visiMisi'])
        ->name('visi-misi');
    Route::get('/struktur-organisasi', [AboutController::class, 'strukturOrganisasi'])
        ->name('struktur-organisasi');
    Route::get('/sejarah', [AboutController::class, 'sejarah'])
        ->name('sejarah');
});

// ── Event / Kegiatan ──────────────────────────────────────────────────────────
Route::prefix('event')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/{slug}', [EventController::class, 'show'])->name('show');
    Route::post('/{slug}/daftar', [EventController::class, 'register'])->name('register')->middleware('throttle:10,1');
    Route::get('/{slug}/sukses', [EventController::class, 'success'])->name('success');
});

// ── Program Kerja ──────────────────────────────────────────────────────────
Route::prefix('program-kerja')->name('programs.')->group(function () {
    Route::get('/', [ProgramController::class, 'index'])->name('index');
    Route::get('/dokumentasi', [ProgramController::class, 'documentation'])->name('documentation');
    Route::get('/dokumentasi-kegiatan', [ProgramController::class, 'documentation'])->name('dokumentasi');
    Route::get('/{slug}', [ProgramController::class, 'show'])->name('show');
});
Route::redirect('/program', '/program-kerja');

// ── Hasil Project ──────────────────────────────────────────────────────────
Route::prefix('hasil-project')->name('projects.')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])
        ->name('index');
    Route::get('/{slug}', [ProjectController::class, 'show'])
        ->name('show');
});

// ── Berita & Informasi ─────────────────────────────────────────────────────
Route::prefix('berita')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])
        ->name('index');
    Route::get('/kategori/{slug}', [NewsController::class, 'byCategory'])
        ->name('category');
    Route::get('/kategori-berita/{slug}', [NewsController::class, 'byCategory'])
        ->name('by_category');
    Route::get('/{slug}', [NewsController::class, 'show'])
        ->name('show');
});

// ── Galeri / Dokumentasi ───────────────────────────────────────────────────
Route::prefix('galeri')->name('gallery.')->group(function () {
    Route::get('/', [GalleryController::class, 'index'])
        ->name('index');
    Route::get('/kegiatan/{slug}', [GalleryController::class, 'byProgram'])
        ->name('by_program');
    Route::get('/program/{slug}', [GalleryController::class, 'byProgram'])
        ->name('by-program');
});

// ── Kontak ─────────────────────────────────────────────────────────────────
Route::prefix('kontak')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])
        ->name('index');
    Route::post('/kirim', [ContactController::class, 'send'])
        ->name('send')
        ->middleware('throttle:5,1'); // 5 requests per minute
});

// ── Search ─────────────────────────────────────────────────────────────────
Route::get('/cari', [SearchController::class, 'index'])
    ->name('search');

// ── Portal Redirect ────────────────────────────────────────────────────────
Route::get('/portal', function () {
    return redirect(config('himasikom.portal.url'));
})->name('portal');

// ── Prestasi / Pencapaian ──────────────────────────────────────────────────
Route::prefix('prestasi')->name('prestasi.')->group(function () {
    Route::get('/', [PrestasiController::class, 'index'])->name('index');
    Route::get('/{slug}', [PrestasiController::class, 'show'])->name('show');
});

Route::get('/admin', function () {
    return redirect(config('himasikom.portal.url'));
})->name('admin');

// ── Sitemap & SEO ──────────────────────────────────────────────────────────
Route::get('/sitemap.xml', [SitemapController::class, 'index'])
    ->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])
    ->name('robots');

// ── Error Pages ────────────────────────────────────────────────────────────
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
