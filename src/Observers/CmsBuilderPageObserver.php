<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsBuilderPage;
use VmEngine\WebMS\Services\CmsRouteSyncService;

class CmsBuilderPageObserver
{
    public function __construct(private readonly CmsRouteSyncService $routes) {}

    public function created(CmsBuilderPage $page): void
    {
        $this->routes->syncBuilderPage($page);
    }

    public function updated(CmsBuilderPage $page): void
    {
        // In `updated` the original still holds the previous slug.
        if ($page->wasChanged('slug')) {
            $this->routes->forgetBuilderPage($page, (string) $page->getOriginal('slug'));
        }

        $this->routes->syncBuilderPage($page);
    }

    public function deleted(CmsBuilderPage $page): void
    {
        $this->routes->forgetBuilderPage($page);
    }
}
