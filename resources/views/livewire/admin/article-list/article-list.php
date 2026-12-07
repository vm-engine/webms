<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WebMS\Concerns\RemembersQueryParams;
use VmEngine\WebMS\Concerns\WithListFilters;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsArticleService;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\WithCmsAccessChecks;

new class extends Component
{
    use RemembersQueryParams, WithCmsAccessChecks, WithListFilters, WithPagination;

    /**
     * @return array<int, string>
     */
    protected function listFilters(): array
    {
        return ['filterStatus', 'filterSection', 'filterCategory'];
    }

    public ?int $sectionId = null;

    #[Url()]
    public string $q = '';

    #[Url()]
    public string $filterStatus = '';

    #[Url()]
    public ?int $filterSection = null;

    #[Url()]
    public ?int $filterCategory = null;

    #[Url()]
    public int $limit = 15;

    #[Url()]
    public string $sort = 'created_at';

    #[Url()]
    public string $sortDirection = 'desc';

    public function mount(?int $sectionId = null): void
    {
        $this->sectionId = $sectionId;
        if ($sectionId) {
            $this->filterSection = $sectionId;
        }
    }

    protected function rememberedParams(): array
    {
        return ['q', 'filterStatus', 'filterSection', 'filterCategory'];
    }

    public function title(): string
    {
        return __('webms::labels.article_list');
    }

    public function updated(string $property): void
    {
        if ($property === 'filterSection') {
            $this->filterCategory = null;
            unset($this->categoryOptions);
        }
        $this->resetPage();
    }

    public function sortData(string $sort): void
    {
        if ($this->sort === $sort && $this->sortDirection === 'asc') {
            $this->sortDirection = 'desc';
        } elseif ($this->sort === $sort && $this->sortDirection === 'desc') {
            $this->reset('sort', 'sortDirection');

            return;
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sort = $sort;
    }

    public function delete(string $token): void
    {
        try {
            app(CmsArticleService::class)->deleteArticleByToken(
                $token,
                fn (CmsArticle $item) => app(CmsAccessService::class)->authorizeManage($item, 'webms.article.delete'),
            );
        } catch (Exception $e) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: $e->getMessage());

            return;
        }

        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.article_deleted'));
        unset($this->articleList);
    }

    #[Computed()]
    public function articleList()
    {
        return app(CmsArticleService::class)->paginateArticles(
            filters: [
                'q' => $this->q,
                'status' => $this->filterStatus,
                'sectionId' => $this->sectionId ?: $this->filterSection,
                'categoryId' => $this->filterCategory,
            ],
            sort: $this->sort,
            direction: $this->sortDirection,
            perPage: $this->limit,
        );
    }

    #[Computed()]
    public function section(): ?CmsSection
    {
        return $this->sectionId ? app(CmsArticleService::class)->findSectionById($this->sectionId) : null;
    }

    #[Computed()]
    public function sectionOptions(): array
    {
        return app(CmsArticleService::class)->getSectionOptions();
    }

    #[Computed()]
    public function categoryOptions(): array
    {
        return app(CmsArticleService::class)->getCategoryOptions(
            sectionId: $this->sectionId ?? $this->filterSection,
        );
    }

    #[Computed()]
    public function statusOptions(): array
    {
        return [
            ['value' => '', 'label' => __('webms::labels.filter_any')],
            ['value' => 'draft', 'label' => __('webms::labels.status_draft')],
            ['value' => 'published', 'label' => __('webms::labels.status_published')],
            ['value' => 'scheduled', 'label' => __('webms::labels.status_scheduled')],
        ];
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        $bc = Breadcrumbs::make(label: __('webms::labels.article_list'));
        if ($this->section) {
            $bc = Breadcrumbs::make(label: __('webms::labels.section_list'), url: route('webms.admin.section.index'))
                ->add(label: $this->section->title, url: route('webms.admin.section.index'))
                ->add(label: __('webms::labels.article_list'));
        }

        return $bc;
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
