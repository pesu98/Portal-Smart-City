<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\InitiativeController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PortalPageSettingController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PublicGalleryController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\InitiativesController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\WorkbookPreviewController;
use App\Http\Middleware\EnsureAdminSessionIsActive;
use Illuminate\Support\Facades\Route;

Route::get('/ratings', [RatingController::class, 'index'])->name('ratings.index');
Route::get('/ratings/level-{level}', [RatingController::class, 'show'])->whereIn('level', ['1', '2', '3', '4'])->name('ratings.show');

// Explicit page routes; the original .php URLs remain bookmarked aliases.
Route::get('/about', [PortalController::class, 'show'])->defaults('page', 'about')->name('about');
Route::get('/about.php', [PortalController::class, 'legacy'])->defaults('page', 'about');
Route::get('/achievements', [PortalController::class, 'show'])->defaults('page', 'achievements')->name('achievements');
Route::get('/achievements.php', [PortalController::class, 'legacy'])->defaults('page', 'achievements');
Route::get('/dashboard', [PortalController::class, 'show'])->defaults('page', 'dashboard')->name('dashboard');
Route::get('/dashboard.php', [PortalController::class, 'legacy'])->defaults('page', 'dashboard');
Route::get('/domains', [PortalController::class, 'show'])->defaults('page', 'domains')->name('domains');
Route::get('/domains.php', [PortalController::class, 'legacy'])->defaults('page', 'domains');
Route::get('/gallery', [PublicGalleryController::class, 'index'])->name('gallery');
Route::get('/gallery.php', [PortalController::class, 'legacy'])->defaults('page', 'gallery');
Route::get('/governance', [PortalController::class, 'show'])->defaults('page', 'governance')->name('governance');
Route::get('/governance.php', [PortalController::class, 'legacy'])->defaults('page', 'governance');
Route::get('/', [PortalController::class, 'show'])->defaults('page', 'index')->name('home');
Route::get('/index.php', [PortalController::class, 'legacy'])->defaults('page', 'index');
Route::get('/initiatives', [PortalController::class, 'show'])->defaults('page', 'initiatives')->name('initiatives');
Route::get('/initiatives.php', [PortalController::class, 'legacy'])->defaults('page', 'initiatives');
Route::get('/inisiatif/{slug}', [InitiativesController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('initiatives.show');
Route::get('/intelligent-traffic-light', [\App\Http\Controllers\WorkbookIndicatorController::class, 'trafficLight'])->name('intelligent-traffic-light');
Route::get('/indicators/{number}', [\App\Http\Controllers\WorkbookIndicatorController::class, 'show'])->whereNumber('number')->name('indicators.show');
Route::get('/intelligent-traffic-light.php', [PortalController::class, 'legacy'])->defaults('page', 'intelligent-traffic-light');
Route::get('/preview', function () {
    return view('pages.intelligent-traffic-light');
});
Route::get('/journey', [PortalController::class, 'show'])->defaults('page', 'journey')->name('journey');
Route::get('/journey.php', [PortalController::class, 'legacy'])->defaults('page', 'journey');
Route::get('/news', [PublicNewsController::class, 'index'])->name('news');
Route::get('/news/{news}', [PublicNewsController::class, 'show'])->whereNumber('news')->name('news.show');
Route::get('/news.php', [PortalController::class, 'legacy'])->defaults('page', 'news');
Route::get('/parkmax', [PortalController::class, 'show'])->defaults('page', 'parkmax')->name('parkmax');
Route::get('/parkmax.php', [PortalController::class, 'legacy'])->defaults('page', 'parkmax');
Route::get('/smart-economy', [PortalController::class, 'show'])->defaults('page', 'smart-economy')->name('smart-economy');
Route::get('/smart-economy.php', [PortalController::class, 'legacy'])->defaults('page', 'smart-economy');
Route::get('/smart-environment', [PortalController::class, 'show'])->defaults('page', 'smart-environment')->name('smart-environment');
Route::get('/smart-environment.php', [PortalController::class, 'legacy'])->defaults('page', 'smart-environment');
Route::get('/smart-governance', [PortalController::class, 'show'])->defaults('page', 'smart-governance')->name('smart-governance');
Route::get('/smart-governance.php', [PortalController::class, 'legacy'])->defaults('page', 'smart-governance');
Route::get('/smart-infrastructure', [PortalController::class, 'show'])->defaults('page', 'smart-infrastructure')->name('smart-infrastructure');
Route::get('/smart-infrastructure.php', [PortalController::class, 'legacy'])->defaults('page', 'smart-infrastructure');
Route::get('/smart-living', [PortalController::class, 'show'])->defaults('page', 'smart-living')->name('smart-living');
Route::get('/smart-living.php', [PortalController::class, 'legacy'])->defaults('page', 'smart-living');
Route::get('/smart-mobility', [PortalController::class, 'show'])->defaults('page', 'smart-mobility')->name('smart-mobility');
Route::get('/smart-mobility.php', [PortalController::class, 'legacy'])->defaults('page', 'smart-mobility');
Route::get('/smart-people', [PortalController::class, 'show'])->defaults('page', 'smart-people')->name('smart-people');
Route::get('/smart-people.php', [PortalController::class, 'legacy'])->defaults('page', 'smart-people');
Route::get('/index.html', [PortalController::class, 'legacy'])->defaults('page', 'index');
Route::get('/domain-indicators', [PortalController::class, 'domain'])->name('domain-indicators');
Route::get('/domain-indicators.php', [PortalController::class, 'domain']);

Route::get('/admin/login', [SessionController::class, 'create'])->middleware(EnsureAdminSessionIsActive::class)->name('login');
Route::post('/admin/login', [SessionController::class, 'store'])->middleware('throttle:10,1')->name('admin.login.store');
Route::prefix('admin')->name('admin.')->middleware([EnsureAdminSessionIsActive::class, 'auth'])->group(function () {
    Route::get('/workbook/indicators/{domain}', [WorkbookPreviewController::class, 'indicators'])->name('workbook.indicators');
    Route::get('/workbook/indicator/{number}', [WorkbookPreviewController::class, 'detail'])->whereNumber('number')->name('workbook.indicator');
    Route::get('/workbook/ratings', [WorkbookPreviewController::class, 'ratings'])->name('workbook.ratings');
    Route::get('/session', [SessionController::class, 'status'])->name('session.status');
    Route::post('/session/activity', [SessionController::class, 'status'])->middleware('throttle:30,1')->name('session.activity');
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/page-headers', [PortalPageSettingController::class, 'index'])->name('page-headers.index');
    Route::post('page-settings/{page}/header-image', [PortalPageSettingController::class, 'update'])
        ->name('page-settings.header-image.update');
    Route::match(['post', 'put'], 'news/preview/{news?}', [NewsController::class, 'preview'])->whereNumber('news')->name('news.preview');
    Route::resource('news', NewsController::class)->except('show');
    Route::get('initiatives/catalog/{slug}/edit', [InitiativeController::class, 'editCatalog'])->where('slug', '[a-z0-9-]+')->name('initiatives.catalog.edit');
    Route::put('initiatives/catalog/{slug}', [InitiativeController::class, 'updateCatalog'])->where('slug', '[a-z0-9-]+')->name('initiatives.catalog.update');
    Route::get('initiatives/{initiative}/preview', [InitiativesController::class, 'preview'])->whereNumber('initiative')->name('initiatives.preview');
    Route::resource('initiatives', InitiativeController::class)->except('show');
    Route::resource('achievements', AchievementController::class)->except('show');
    Route::resource('gallery', GalleryAlbumController::class)->parameters(['gallery' => 'album'])->except('show');
    Route::get('gallery/{album}/images', [GalleryImageController::class, 'index'])->name('gallery.images.index');
    Route::post('gallery/{album}/images', [GalleryImageController::class, 'store'])->name('gallery.images.store');
    Route::put('gallery/{album}/images', [GalleryImageController::class, 'update'])->name('gallery.images.update');
    Route::delete('gallery/{album}/images', [GalleryImageController::class, 'destroy'])->name('gallery.images.destroy');
});
