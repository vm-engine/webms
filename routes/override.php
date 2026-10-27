<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use VmEngine\WebMS\Facades\Routes;
use VmEngine\WebMS\Http\Controllers\FeedController;
use VmEngine\WebMS\Http\Controllers\SitemapController;
use VmEngine\WebMS\Http\Middleware\SetLocale;

// Sitemap at the site root.
Route::get('/sitemap.xml', SitemapController::class)->name('webms.sitemap');

// RSS feeds at root (primary locale); locale-prefixed copies only when multi-language is on.
$feeds = function (string $nameSuffix = ''): void {
    Route::get('/feed/articles.xml', [FeedController::class, 'articles'])->name('webms.feed.articles'.$nameSuffix);
    Route::get('/feed/articles/{section}.xml', [FeedController::class, 'section'])
        ->where('section', '[A-Za-z0-9_-]+')
        ->name('webms.feed.section'.$nameSuffix);
    Route::get('/feed/downloads.xml', [FeedController::class, 'downloads'])->name('webms.feed.downloads'.$nameSuffix);
    Route::get('/feed/gallery.xml', [FeedController::class, 'gallery'])->name('webms.feed.gallery'.$nameSuffix);
};

$feeds();

if (Routes::isMultiLanguage()) {
    $locales = array_map(
        fn (string $locale): string => preg_quote($locale, '/'),
        array_filter((array) config('webms.locales', []), 'is_string'),
    );

    Route::prefix('{locale}')
        ->where(['locale' => implode('|', $locales)])
        ->middleware(SetLocale::class)
        ->group(fn () => $feeds('.locale'));
}
