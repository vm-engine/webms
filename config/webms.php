<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Languages
    |--------------------------------------------------------------------------
    |
    | multi_language: locale-prefixed public URLs (/en/about, /id/about).
    | locales: enabled content locales. primary_locale: stored in the base
    | content columns (null = config('app.locale')); other locales live in
    | webms_translations. language_names / language_icons override the
    | switcher's label and icon per locale (image path/URL, CSS class or emoji).
    |
    */

    'multi_language' => env('WEBMS_MULTI_LANGUAGE', false),
    'locales' => ['en'],
    'primary_locale' => null,
    'language_names' => [],
    'language_icons' => [],

    /*
    | Seconds a public path → handler lookup is cached. 0 disables caching.
    */

    'route_cache_ttl' => 60,

    'sitemap' => [
        'static_paths' => ['/'],
    ],

    'search' => [
        'engine' => 'database',          // 'database' | 'scout'
        'scout_content_limit' => 5000,
        'slug' => 'search',
        'per_page' => 10,
        'rate_limit' => 30,               // searches per minute per IP
        'suggest_rate_limit' => 120,
        'popular_min_hits' => 3,
        'popular_limit' => 8,
    ],

    'analytics' => [
        // Dev-only dummy Google data for the Analytics dashboard (never in production or tests).
        'fake' => false,
    ],

    /*
    | Who per-item access lists can name: 'users', 'spatie' (users + spatie
    | roles) or a class implementing VmEngine\WebMS\Contracts\PrincipalResolver.
    */

    'principals' => 'users',

    /*
    | 'auto' uses vm-engine/file-manager's picker when it is installed;
    | true / false force it on or off. Without it, file fields are uploads.
    */

    'file_manager' => 'auto',

    /*
    | Uploads when vm-engine/file-manager is not used. Files land on a public
    | disk, so svg/html stay off the list: both can carry script.
    */

    'uploads' => [
        'disk' => 'public',
        'path' => 'webms/uploads',
        'max_kb' => 10240,
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'zip', 'mp4'],
    ],

    'editor' => [
        'height' => 400,
    ],

    /* URL prefix of the package asset route (CSS, JS, fonts, editor). */
    'assets_prefix' => 'webms-assets',

    'admin' => [
        'enabled' => true,
        'prefix' => 'admin/cms',
        'middleware' => ['web', 'auth'],
        'ability' => 'webms.access',
        // null = the host app's `layouts::app`, or the bundled `webms::layouts.admin` when it has none.
        'layout' => null,
        // Route name of the host's dashboard, shown as the first breadcrumb. null = none.
        'home_route' => null,
    ],

    'frontend' => [
        'layout' => 'webms::layouts.frontend',
        'download_prefix' => 'webms-download',
    ],

    /*
    |--------------------------------------------------------------------------
    | Page Builder
    |--------------------------------------------------------------------------
    |
    | Extra templates for builder pages, merged over the package ones (`full`,
    | `sidebar-right`); the same key replaces a package template. Entries whose
    | view is missing or that declare no regions are ignored. Region labels may
    | be translation keys.
    |   'landing' => ['name' => 'Landing', 'view' => 'builder.landing',
    |                 'regions' => ['hero' => 'Hero', 'main' => 'Main']],
    |
    */

    'builder' => [
        'templates' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    |
    | global = false: headers only on WebMS admin and public routes.
    | global = true: pushed onto every `web` request.
    | Extra allowed hosts per directive (e.g. 'https://cdn.example.com').
    |
    */

    'csp' => [
        'enabled' => true,
        'global' => false,
        'script_src' => [],
        'style_src' => [],
        'img_src' => [],
        'font_src' => [],
        'connect_src' => [],
        'frame_src' => [],
        'media_src' => [],
    ],
];
