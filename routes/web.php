<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Middleware\SetLocale;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CultureArtController as AdminCultureArtController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HomepageSectionController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Public\AnalyticsController;
use App\Http\Controllers\Public\CultureController;
use App\Http\Controllers\Public\DestinationController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\JournalController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\SitemapController;

/*
|--------------------------------------------------------------------------
| Public Tourism Website Routes (SSR Blade for Optimal SEO)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/culture-arts', [CultureController::class, 'index'])->name('culture.index');
Route::get('/culture-arts/{slug}', [CultureController::class, 'show'])->name('culture.show');
Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
Route::get('/journal/{slug}', [JournalController::class, 'show'])->name('journal.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Language switcher
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, SetLocale::SUPPORTED)) {
        Session::put('locale', $locale);
    }
    return back();
})->name('lang.switch');

// SEO & Analytics
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::post('/analytics/track', [AnalyticsController::class, 'track'])->name('analytics.track');

/*
|--------------------------------------------------------------------------
| Admin CMS Routes (Inertia + React + TypeScript/JSX)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['inertia'])->group(function () {
    // Guest routes for login
    Route::middleware('admin.guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.post');
    });

    // Authenticated admin routes
    Route::middleware(['admin.auth', 'admin.role:super_admin,editor'])->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Core Content CRUD
        Route::resource('destinations', AdminDestinationController::class)->except(['show']);
        Route::post('destinations/{destination}/sync-rating', [AdminDestinationController::class, 'syncRating'])->name('destinations.sync-rating');
        Route::resource('culture-arts', AdminCultureArtController::class)->except(['show']);
        Route::post('culture-arts/{cultureArt}/sync-rating', [AdminCultureArtController::class, 'syncRating'])->name('culture-arts.sync-rating');
        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
        Route::resource('tags', TagController::class)->except(['show', 'create', 'edit']);
        Route::resource('media', MediaController::class)->except(['show', 'create', 'edit']);
        Route::resource('galleries', GalleryController::class)->except(['show', 'create']);
        Route::post('galleries/{gallery}/sync-media', [GalleryController::class, 'syncMedia'])->name('galleries.sync-media');
        Route::resource('pages', AdminPageController::class)->except(['show']);

        // Navigation Menus
        Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
        Route::post('menus/{menu}/items', [MenuController::class, 'storeItem'])->name('menus.items.store');
        Route::put('menu-items/{menuItem}', [MenuController::class, 'updateItem'])->name('menus.items.update');
        Route::delete('menu-items/{menuItem}', [MenuController::class, 'destroyItem'])->name('menus.items.destroy');

        // Homepage Sections
        Route::get('homepage-sections', [HomepageSectionController::class, 'index'])->name('homepage-sections.index');
        Route::put('homepage-sections/{homepageSection}', [HomepageSectionController::class, 'update'])->name('homepage-sections.update');
        Route::post('homepage-sections/{homepageSection}/toggle', [HomepageSectionController::class, 'toggle'])->name('homepage-sections.toggle');

        // SEO & Redirects
        Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
        Route::post('seo/redirects', [SeoController::class, 'storeRedirect'])->name('seo.redirects.store');
        Route::delete('seo/redirects/{seoRedirect}', [SeoController::class, 'destroyRedirect'])->name('seo.redirects.destroy');

        // Activity Logs & Revisions
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

        // Website Settings & Languages
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('languages/{language}/toggle', [SettingController::class, 'toggleLanguage'])->name('languages.toggle');

        // Super Admin Only: Users & Roles
        Route::middleware('admin.role:super_admin')->group(function () {
            Route::get('users', [RoleController::class, 'index'])->name('users.index');
            Route::post('users', [RoleController::class, 'storeAdmin'])->name('users.store');
            Route::post('users/{admin}/toggle', [RoleController::class, 'toggleAdmin'])->name('users.toggle');
        });
    });
});
