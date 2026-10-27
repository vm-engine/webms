<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsMenuItem;
use VmEngine\WebMS\Services\CmsRouteSyncService;

class CmsMenuItemObserver
{
    public function __construct(private readonly CmsRouteSyncService $routes) {}

    /**
     * @return array<string, mixed>
     */
    private function overrideParams(CmsMenuItem $item): array
    {
        $params = [];
        if (! empty($item->custom_view)) {
            $params['custom_view'] = $item->custom_view;
        }
        if (! empty($item->custom_layout)) {
            $params['custom_layout'] = $item->custom_layout;
        }

        return $params;
    }

    public function created(CmsMenuItem $item): void
    {
        if ($item->target_type === 'album_list') {
            $this->routes->syncGalleryIndex($item->target_url ?: 'gallery', $this->overrideParams($item));
        }

        if ($item->target_type === 'download_list') {
            $this->routes->syncDownloadIndex($item->target_url ?: 'downloads', $this->overrideParams($item));
        }
    }

    public function updated(CmsMenuItem $item): void
    {
        $oldType = $item->getOriginal('target_type');

        if ($item->target_type === 'album_list' || $oldType === 'album_list') {
            $oldSlug = $item->getOriginal('target_url') ?: 'gallery';
            $newSlug = $item->target_url ?: 'gallery';

            if ($oldSlug !== $newSlug) {
                $this->routes->forgetGalleryIndex($oldSlug);
            }

            if ($item->target_type === 'album_list') {
                $this->routes->syncGalleryIndex($newSlug, $this->overrideParams($item));
            }
        }

        if ($item->target_type === 'download_list' || $oldType === 'download_list') {
            $oldSlug = $item->getOriginal('target_url') ?: 'downloads';
            $newSlug = $item->target_url ?: 'downloads';

            if ($oldSlug !== $newSlug) {
                $this->routes->forgetDownloadIndex($oldSlug);
            }

            if ($item->target_type === 'download_list') {
                $this->routes->syncDownloadIndex($newSlug, $this->overrideParams($item));
            }
        }
    }

    public function deleted(CmsMenuItem $item): void
    {
        if ($item->target_type === 'album_list') {
            $this->routes->forgetGalleryIndex($item->target_url ?: 'gallery');
        }

        if ($item->target_type === 'download_list') {
            $this->routes->forgetDownloadIndex($item->target_url ?: 'downloads');
        }
    }
}
