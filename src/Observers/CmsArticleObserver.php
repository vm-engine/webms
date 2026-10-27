<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Services\CmsRouteSyncService;

class CmsArticleObserver
{
    public function __construct(private readonly CmsRouteSyncService $routes) {}

    public function created(CmsArticle $article): void
    {
        $this->routes->syncArticle($article);
    }

    public function updated(CmsArticle $article): void
    {
        $this->routes->syncArticle($article);
    }

    public function deleted(CmsArticle $article): void
    {
        $this->routes->forgetArticle($article);
    }
}
