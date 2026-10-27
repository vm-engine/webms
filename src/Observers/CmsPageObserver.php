<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsRouteSyncService;

class CmsPageObserver
{
    public function __construct(private readonly CmsRouteSyncService $routes) {}

    public function created(CmsPage $page): void
    {
        app(CmsAccessService::class)->forgetPageTree();
        $this->routes->syncPage($page);
    }

    public function updated(CmsPage $page): void
    {
        app(CmsAccessService::class)->forgetPageTree();

        // Slug, parent or visibility changes affect every descendant's route/index entry
        if ($page->wasChanged(['full_slug', 'parent_id', 'visibility'])) {
            $this->routes->syncPageDescendants($page);
        }

        $this->routes->syncPage($page);
    }

    public function deleted(CmsPage $page): void
    {
        app(CmsAccessService::class)->forgetPageTree();
        $this->routes->forgetPage($page);
    }
}
