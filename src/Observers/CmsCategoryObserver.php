<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Services\CmsRouteSyncService;

class CmsCategoryObserver
{
    public function __construct(private readonly CmsRouteSyncService $routes) {}

    public function created(CmsCategory $category): void
    {
        $this->routes->syncCategory($category);
    }

    public function updated(CmsCategory $category): void
    {
        if ($category->wasChanged('slug')) {
            $category->loadMissing(['section', 'articles']);
            $this->routes->forgetCategoryByOldSlug(
                $category->section->slug,
                $category->getOriginal('slug'),
                $category,
            );
        }

        $this->routes->syncCategory($category);

        // Re-sync articles so their routes reflect the new category slug
        $category->loadMissing('articles');
        foreach ($category->articles as $article) {
            $this->routes->syncArticle($article);
        }
    }

    public function deleted(CmsCategory $category): void
    {
        $this->routes->forgetCategory($category);
    }
}
