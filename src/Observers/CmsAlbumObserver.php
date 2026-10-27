<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Services\CmsRouteSyncService;

class CmsAlbumObserver
{
    public function __construct(private readonly CmsRouteSyncService $routes) {}

    public function created(CmsAlbum $album): void
    {
        $this->routes->syncAlbum($album);
    }

    public function updated(CmsAlbum $album): void
    {
        $this->routes->syncAlbum($album);
    }

    public function deleted(CmsAlbum $album): void
    {
        $this->routes->forgetAlbum($album);
    }
}
