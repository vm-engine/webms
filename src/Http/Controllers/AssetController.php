<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serves vm-engine/webms's package-owned assets (resources/dist) without a
 * host build step: the prebuilt admin/frontend CSS, the Alpine kit, and the
 * vendored Jodit, flatpickr, SortableJS and Phosphor files.
 *
 * Only whitelisted files are served (lookup, never path joining), with a
 * one-year immutable cache; url() appends ?v={filemtime} for cache-busting.
 */
final class AssetController
{
    private const FILES = [
        'webms-admin.css' => 'text/css; charset=UTF-8',
        'webms-admin.js' => 'text/javascript; charset=UTF-8',
        'webms-rte.js' => 'text/javascript; charset=UTF-8',
        'webms-frontend.css' => 'text/css; charset=UTF-8',
        'webms-frontend.js' => 'text/javascript; charset=UTF-8',
        // Vendored @phosphor-icons/web 2.1.2, regular weight (MIT, phosphor-LICENSE).
        'phosphor.css' => 'text/css; charset=UTF-8',
        'Phosphor.woff2' => 'font/woff2',
        // Vendored jodit 4.18.4 "fat" build (MIT, jodit/LICENSE).
        'jodit/jodit.min.js' => 'text/javascript; charset=UTF-8',
        'jodit/jodit.min.css' => 'text/css; charset=UTF-8',
        // Vendored flatpickr 4.6.13 (MIT, flatpickr/LICENSE).
        'flatpickr/flatpickr.min.js' => 'text/javascript; charset=UTF-8',
        'flatpickr/flatpickr.min.css' => 'text/css; charset=UTF-8',
        // Vendored SortableJS 1.15.6 (MIT, sortable/LICENSE).
        'sortable/Sortable.min.js' => 'text/javascript; charset=UTF-8',
    ];

    public function __invoke(string $file): BinaryFileResponse
    {
        abort_unless(array_key_exists($file, self::FILES), 404);

        return response()->file(self::path($file), [
            'Content-Type' => self::FILES[$file],
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public static function url(string $file): string
    {
        $version = (string) (@filemtime(self::path($file)) ?: '0');

        return route('webms.assets', ['file' => $file, 'v' => $version]);
    }

    /**
     * @return list<string>
     */
    public static function files(): array
    {
        return array_keys(self::FILES);
    }

    private static function path(string $file): string
    {
        return dirname(__DIR__, 3).'/resources/dist/'.$file;
    }
}
