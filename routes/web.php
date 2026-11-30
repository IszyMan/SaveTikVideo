<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\PostTranslationController;


/*
|--------------------------------------------------------------------------
| Global SEO Routes
|--------------------------------------------------------------------------
|
| These are site-wide resources and are not localized.
|
*/

Route::get('/sitemaps.xml', [SitemapController::class, 'index'])
    ->name('sitemap');

// Keep the old sitemap address working.
Route::redirect('/sitemap.xml', '/sitemaps.xml', 301);

Route::get('/sitemap-style.xsl', [SitemapController::class, 'style'])
    ->name('sitemap.style');

Route::get(
    '/{language}-sitemap.xml',
    [SitemapController::class, 'language']
)
    ->where(
        'language',
        'english|spanish|portuguese|indonesian|german|vietnamese|arabic|french'
    )
    ->name('sitemap.language');

Route::get('/robots.txt', [RobotsController::class, 'index'])
    ->name('robots');


Route::get('/share-target', [HomeController::class, 'share'])
    ->middleware('throttle:30,1')
    ->name('pwa.share');

/*
|--------------------------------------------------------------------------
| English Routes
|--------------------------------------------------------------------------
|
| English is the default language.
|
| IMPORTANT:
| We keep the existing English URLs exactly as they are.
|
| /
| /blog
| /blog/{slug}
| /about-us
| /contact
| etc.
|
*/

Route::middleware('locale')->group(function () {

    Route::get('/', [HomeController::class, 'index'])
        ->name('home');

    Route::post('/', [DownloadController::class, 'download'])
        ->name('download');


    foreach (['tiktok', 'facebook', 'instagram', 'x', 'youtube'] as $platform) {
        Route::get("/{$platform}-downloader", [DownloadController::class, 'page'])
            ->defaults('downloader_platform', $platform)
            ->name("{$platform}.downloader");

        Route::post("/{$platform}-downloader", [DownloadController::class, 'download'])
            ->defaults('downloader_platform', $platform)
            ->name("{$platform}.download");
    }    


    /*
    |--------------------------------------------------------------------------
    | English Blog
    |--------------------------------------------------------------------------
    */

    Route::get('/blog', [BlogController::class, 'index'])
        ->name('blog.index');

    Route::get('/blog/{slug}', [BlogController::class, 'show'])
        ->name('blog.show');


    /*
    |--------------------------------------------------------------------------
    | English Static Pages
    |--------------------------------------------------------------------------
    */

    Route::get('/about-us', [PageController::class, 'about'])
        ->name('about-us');

    Route::get('/contact', [PageController::class, 'contact'])
        ->name('contact');

    Route::get('/privacy-policy', [PageController::class, 'privacy'])
        ->name('privacy');

    Route::get('/terms-of-service', [PageController::class, 'terms'])
        ->name('terms');

    Route::get('/disclaimer', [PageController::class, 'disclaimer'])
        ->name('disclaimer');

    Route::get('/dmca', [PageController::class, 'dmca'])
        ->name('dmca');

    Route::get('/faq', [PageController::class, 'faq'])
        ->name('faq');
});


/*
|--------------------------------------------------------------------------
| Localized Routes
|--------------------------------------------------------------------------
|
| Supported localized prefixes:
|
| /es/  Spanish
| /pt/  Portuguese
| /id/  Indonesian
| /de/  German
| /vi/  Vietnamese
| /ar/  Arabic
| /fr/  French
|
| English does NOT use /en/.
|
*/

Route::prefix('{locale}')
    ->where([
        'locale' => 'es|pt|id|de|vi|ar|fr',
    ])
    ->middleware('locale')
    ->name('localized.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Localized Homepage / Downloader
        |--------------------------------------------------------------------------
        */

        Route::get('/', [HomeController::class, 'index'])
            ->name('home');

        Route::post('/', [DownloadController::class, 'download'])
            ->name('download');

        foreach (['tiktok', 'facebook', 'instagram', 'x', 'youtube'] as $platform) {
            Route::get("/{$platform}-downloader", [DownloadController::class, 'page'])
                ->defaults('downloader_platform', $platform)
                ->name("{$platform}.downloader");

            Route::post("/{$platform}-downloader", [DownloadController::class, 'download'])
                ->defaults('downloader_platform', $platform)
                ->name("{$platform}.download");
        }
        /*
        |--------------------------------------------------------------------------
        | Localized Blog
        |--------------------------------------------------------------------------
        |
        | These routes are being established now.
        |
        | Later, BlogController will be updated so these routes only return
        | posts that have a published translation for the active language.
        |
        */

        Route::get('/blog', [BlogController::class, 'index'])
            ->name('blog.index');

        Route::get('/blog/{slug}', [BlogController::class, 'show'])
            ->name('blog.show');


        /*
        |--------------------------------------------------------------------------
        | Localized Static Pages
        |--------------------------------------------------------------------------
        */

        Route::get('/about-us', [PageController::class, 'about'])
            ->name('about-us');

        Route::get('/contact', [PageController::class, 'contact'])
            ->name('contact');

        Route::get('/privacy-policy', [PageController::class, 'privacy'])
            ->name('privacy');

        Route::get('/terms-of-service', [PageController::class, 'terms'])
            ->name('terms');

        Route::get('/disclaimer', [PageController::class, 'disclaimer'])
            ->name('disclaimer');

        Route::get('/dmca', [PageController::class, 'dmca'])
            ->name('dmca');

        Route::get('/faq', [PageController::class, 'faq'])
            ->name('faq');
    });


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Admin remains outside localization.
|
| /admin/login
| /admin/dashboard
| etc.
|
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::middleware('guest')->group(function () {

            Route::get('/login', [AuthController::class, 'showLogin'])
                ->name('login');

            Route::post('/login', [AuthController::class, 'login'])
                ->name('login.submit');
        });

        Route::middleware(['auth', 'admin'])->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('logout');

            Route::resource('categories', CategoryController::class);

            Route::resource('posts', PostController::class);

            Route::delete(
                'posts/images/{image}',
                [PostController::class, 'deleteImage']
            )->name('posts.images.destroy');
            
            /*
            |--------------------------------------------------------------------------
            | Post Translations
            |--------------------------------------------------------------------------
            */
            
            Route::get(
                '/posts/{post}/translations',
                [PostTranslationController::class, 'index']
            )->name('posts.translations.index');
            
            
            Route::get(
                '/posts/{post}/translations/{locale}/edit',
                [PostTranslationController::class, 'edit']
            )->name('posts.translations.edit');
            
            
            Route::put(
                '/posts/{post}/translations/{locale}',
                [PostTranslationController::class, 'update']
            )->name('posts.translations.update');
            
            
            Route::delete(
                '/posts/{post}/translations/{locale}',
                [PostTranslationController::class, 'destroy']
            )->name('posts.translations.destroy');
        });
    });