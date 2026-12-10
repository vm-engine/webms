<?php

declare(strict_types=1);

use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsArticleService;
use VmEngine\WebMS\Support\FrontendViewResolver;
use VmEngine\WebMS\Support\Robots;
use VmEngine\WebMS\Traits\WithFieldFilters;

new class extends Component
{
    use WithFieldFilters;
    use WithPagination;

    public int $category_id;

    public ?CmsCategory $category = null;

    public function mount(int $category_id): void
    {
        $this->category_id = $category_id;
        $this->category = app(CmsArticleService::class)->findPublishedCategoryOrFailById(
            $category_id,
            ['section'],
        );

        app(CmsAccessService::class)->authorizeView($this->category);
        Robots::apply($this->category);
    }

    public function title(): string
    {
        return $this->category?->translatedMetaTitle() ?? '';
    }

    public function description(): ?string
    {
        return $this->category?->translatedMetaDescription();
    }

    public function render()
    {
        $config = $this->category?->effectiveConfig() ?? [];
        $perPage = $config['items_per_page'] ?? 12;
        $orderBy = $config['order_by'] ?? 'published_at';
        $orderDir = $config['order_dir'] ?? 'desc';

        $filter = $this->fieldFilter($this->category?->section);
        $articles = app(CmsArticleService::class)->paginatePublishedArticlesInCategory(
            categoryId: $this->category_id,
            orderBy: $orderBy,
            orderDir: $orderDir,
            perPage: $perPage,
            scope: fn ($query) => $filter->apply($query),
        );

        $template = FrontendViewResolver::view(
            $this->category?->resolveCustomView(),
            'webms::livewire.frontend.category-list.category-list',
        );

        return view($template, ['category' => $this->category, 'articles' => $articles, 'fieldFilter' => $filter])
            ->title($this->title())
            ->layoutData(['description' => $this->description()])
            ->layout(FrontendViewResolver::layout($this->category?->resolveCustomLayout()));
    }
};
