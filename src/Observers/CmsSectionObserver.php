<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsAccessGrant;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Services\CmsRouteSyncService;

class CmsSectionObserver
{
    public function __construct(private readonly CmsRouteSyncService $routes) {}

    public function created(CmsSection $section): void
    {
        $this->routes->syncSection($section);
    }

    public function updated(CmsSection $section): void
    {
        // Slug or visibility changes affect every category/article route and index entry
        if ($section->wasChanged(['slug', 'visibility'])) {
            $this->routes->syncSectionArticles($section);
        }

        $this->routes->syncSection($section);
    }

    public function deleted(CmsSection $section): void
    {
        // Articles are DB-cascaded (no model events), so drop their grants here.
        CmsAccessGrant::where('grantable_type', (new CmsArticle)->getMorphClass())
            ->whereNotIn('grantable_id', CmsArticle::query()->select('id'))
            ->delete();

        $this->routes->forgetSection($section);
    }
}
