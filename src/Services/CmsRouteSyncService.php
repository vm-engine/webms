<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Services;

use Illuminate\Database\Eloquent\Collection;
use VmEngine\WebMS\Enums\AlbumType;
use VmEngine\WebMS\Facades\Routes;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsBuilderPage;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsMenuItem;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Support\CmsUrl;

class CmsRouteSyncService
{
    public function __construct(private readonly CmsSearchIndexer $search) {}

    public function syncPage(CmsPage $page): void
    {
        if ($page->status !== 'published') {
            $this->forgetPage($page);

            return;
        }

        $path = (string) CmsUrl::path($page);

        Routes::register(
            slug: $path,
            handler: 'webms::frontend.page-viewer',
            params: ['page_id' => $page->id],
            handlerType: 'livewire',
        );

        $this->search->index($page, $path);
    }

    public function forgetPage(CmsPage $page): void
    {
        Routes::forget((string) CmsUrl::path($page));

        $this->search->forget($page);
    }

    /** Builder pages are routed while published; they are not search-indexed. */
    public function syncBuilderPage(CmsBuilderPage $page): void
    {
        if ($page->status !== 'published') {
            $this->forgetBuilderPage($page);

            return;
        }

        Routes::register(
            slug: (string) CmsUrl::path($page),
            handler: 'webms::frontend.builder-page-viewer',
            params: ['builder_page_id' => $page->id],
            handlerType: 'livewire',
        );
    }

    /** Pass $slug to forget a previous path (slug rename). */
    public function forgetBuilderPage(CmsBuilderPage $page, ?string $slug = null): void
    {
        Routes::forget($slug ?? (string) CmsUrl::path($page));
    }

    public function syncSection(CmsSection $section): void
    {
        if ($section->status !== 'published') {
            $this->forgetSection($section);

            return;
        }

        Routes::register(
            slug: (string) CmsUrl::path($section),
            handler: 'webms::frontend.section-list',
            params: ['section_id' => $section->id],
            handlerType: 'livewire',
        );
    }

    public function forgetSection(CmsSection $section): void
    {
        Routes::forget((string) CmsUrl::path($section));

        // Section deletes DB-cascade its categories and articles.
        $this->search->pruneOrphans();
    }

    public function syncCategory(CmsCategory $category): void
    {
        $category->loadMissing('section');
        $section = $category->section;

        if ($section->status !== 'published' || $category->status !== 'published') {
            $this->forgetCategory($category);

            return;
        }

        $path = (string) CmsUrl::path($category);

        Routes::register(
            slug: $path,
            handler: 'webms::frontend.category-list',
            params: ['category_id' => $category->id],
            handlerType: 'livewire',
        );

        $this->search->index($category, $path);
    }

    public function forgetCategory(CmsCategory $category): void
    {
        $category->loadMissing('section');
        Routes::forget((string) CmsUrl::path($category));

        $this->search->forget($category);
    }

    /**
     * Forget a category's old slug (before rename) and all article routes under it.
     */
    public function forgetCategoryByOldSlug(string $sectionSlug, string $oldCategorySlug, CmsCategory $category): void
    {
        Routes::forget($sectionSlug.'/'.$oldCategorySlug);

        foreach ($category->articles as $article) {
            Routes::forget($sectionSlug.'/'.$oldCategorySlug.'/'.$article->slug);
        }
    }

    public function syncArticle(CmsArticle $article): void
    {
        $article->loadMissing(['section', 'category']);
        $section = $article->section;

        if ($article->status->value !== 'published') {
            $this->forgetArticle($article);

            return;
        }

        $path = (string) CmsUrl::path($article);

        Routes::register(
            slug: $path,
            handler: 'webms::frontend.article-viewer',
            params: ['article_id' => $article->id],
            handlerType: 'livewire',
        );

        $this->search->index($article, $path);
    }

    public function forgetArticle(CmsArticle $article): void
    {
        $article->loadMissing(['section', 'category']);
        Routes::forget((string) CmsUrl::path($article));

        $this->search->forget($article);
    }

    public function syncAlbum(CmsAlbum $album): void
    {
        // Only normal albums get a public page; banner albums are frontend-only via component
        if ($album->type !== AlbumType::Normal || $album->status !== 'active') {
            $this->forgetAlbum($album);

            return;
        }

        $path = (string) CmsUrl::path($album);

        Routes::register(
            slug: $path,
            handler: 'webms::frontend.album-viewer',
            params: ['album_id' => $album->id],
            handlerType: 'livewire',
        );

        $this->search->index($album, $path);
    }

    public function forgetAlbum(CmsAlbum $album): void
    {
        Routes::forget((string) CmsUrl::path($album));

        $this->search->forget($album);
    }

    /**
     * @param  array<string, mixed>  $extraParams
     */
    public function syncGalleryIndex(string $slug, array $extraParams = []): void
    {
        Routes::register(
            slug: $slug,
            handler: 'webms::frontend.gallery-list',
            params: $extraParams,
            handlerType: 'livewire',
        );
    }

    public function forgetGalleryIndex(string $slug): void
    {
        // Only remove the fallback if no other album_list item resolves to this slug.
        $effectiveSlug = $slug ?: 'gallery';

        $stillUsed = CmsMenuItem::where('target_type', 'album_list')
            ->get()
            ->contains(fn ($item) => ($item->target_url ?: 'gallery') === $effectiveSlug);

        if (! $stillUsed) {
            Routes::forget($effectiveSlug);
        }
    }

    /**
     * Register the public search page at the configured slug (webms:search-reindex).
     */
    public function syncSearchPage(): void
    {
        Routes::register(
            slug: (string) config('webms.search.slug', 'search'),
            handler: 'webms::frontend.search-results',
            handlerType: 'livewire',
        );
    }

    public function getDownloadPrefix(): string
    {
        return CmsUrl::downloadPrefix();
    }

    public function syncDownload(CmsDownload $download): void
    {
        if ($download->status !== 'active') {
            $this->forgetDownload($download);

            return;
        }

        $path = (string) CmsUrl::path($download);

        Routes::register(
            slug: $path,
            handler: 'webms::frontend.download-viewer',
            params: ['download_id' => $download->id],
            handlerType: 'livewire',
        );

        $this->search->index($download, $path);
    }

    public function forgetDownload(CmsDownload $download): void
    {
        Routes::forget((string) CmsUrl::path($download));

        $this->search->forget($download);
    }

    /**
     * @param  array<string, mixed>  $extraParams
     */
    public function syncDownloadIndex(string $slug, array $extraParams = []): void
    {
        $effectiveSlug = $slug ?: 'downloads';

        Routes::register(
            slug: $effectiveSlug,
            handler: 'webms::frontend.download-list',
            params: $extraParams,
            handlerType: 'livewire',
        );

        // Re-sync all active downloads so their routes use the new prefix
        CmsDownload::active()->get()->each(fn ($d) => $this->syncDownload($d));
    }

    public function forgetDownloadIndex(string $slug): void
    {
        $effectiveSlug = $slug ?: 'downloads';

        $stillUsed = CmsMenuItem::where('target_type', 'download_list')
            ->get()
            ->contains(fn ($item) => ($item->target_url ?: 'downloads') === $effectiveSlug);

        if (! $stillUsed) {
            Routes::forget($effectiveSlug);
        }

        // Re-sync all active downloads so their routes reflect the new effective prefix
        CmsDownload::active()->get()->each(fn ($d) => $this->syncDownload($d));
    }

    /**
     * Re-sync all child pages when a parent page's slug changes.
     */
    public function syncPageDescendants(CmsPage $page): void
    {
        foreach ($page->children as $child) {
            $child->full_slug = $page->full_slug.'/'.$child->slug;
            $child->saveQuietly();
            $this->syncPage($child);
            $this->syncPageDescendants($child);
        }
    }

    /**
     * Re-sync all articles in a section when section slug changes.
     */
    public function syncSectionArticles(CmsSection $section): void
    {
        foreach ($section->categories as $category) {
            $this->syncCategory($category);
            foreach ($category->articles as $article) {
                $this->syncArticle($article);
            }
        }

        /** @var Collection<int, CmsArticle> $directArticles */
        $directArticles = $section->articles()->whereNull('category_id')->get();
        foreach ($directArticles as $article) {
            $this->syncArticle($article);
        }
    }
}
