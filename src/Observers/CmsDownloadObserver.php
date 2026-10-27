<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Services\CmsRouteSyncService;

class CmsDownloadObserver
{
    public function __construct(private readonly CmsRouteSyncService $routes) {}

    public function created(CmsDownload $download): void
    {
        $this->routes->syncDownload($download);
    }

    public function updated(CmsDownload $download): void
    {
        $this->routes->syncDownload($download);
    }

    public function deleted(CmsDownload $download): void
    {
        $this->routes->forgetDownload($download);
    }
}
