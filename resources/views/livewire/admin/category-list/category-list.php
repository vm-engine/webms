<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WebMS\Concerns\WithListFilters;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsArticleService;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\WithCmsAccessChecks;

new class extends Component
{
    use WithCmsAccessChecks, WithListFilters, WithPagination;

    /**
     * @return array<int, string>
     */
    protected function listFilters(): array
    {
        return ['filterStatus'];
    }

    public int $sectionId;

    #[Url()]
    public string $q = '';

    #[Url()]
    public string $filterStatus = '';

    #[Url()]
    public int $limit = 15;

    #[Url()]
    public string $sort = 'sort_order';

    #[Url()]
    public string $sortDirection = 'asc';

    public function mount(int $sectionId): void
    {
        $this->sectionId = $sectionId;
    }

    public function title(): string
    {
        return __('webms::labels.category_list');
    }

    public function updated(): void
    {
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
            app(CmsArticleService::class)->deleteCategoryByToken(
                $token,
                fn (CmsCategory $item) => app(CmsAccessService::class)->authorizeManage($item, 'webms.article.category.delete'),
            );
        } catch (Exception $e) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: $e->getMessage());

            return;
        }

        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.category_deleted'));
        unset($this->categoryList);
    }

    #[Computed()]
    public function categoryList()
    {
        return app(CmsArticleService::class)->paginateCategoriesInSection(
            sectionId: $this->sectionId,
            filters: ['q' => $this->q, 'status' => $this->filterStatus],
            sort: $this->sort,
            direction: $this->sortDirection,
            perPage: $this->limit,
        );
    }

    #[Computed()]
    public function section(): ?CmsSection
    {
        return app(CmsArticleService::class)->findSectionById($this->sectionId);
    }

    #[Computed()]
    public function statusOptions(): array
    {
        return [
            ['value' => '', 'label' => __('webms::labels.filter_any')],
            ['value' => 'draft', 'label' => __('webms::labels.status_draft')],
            ['value' => 'published', 'label' => __('webms::labels.status_published')],
        ];
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        $bc = Breadcrumbs::make(label: __('webms::labels.section_list'), url: route('webms.admin.section.index'));
        if ($this->section) {
            $bc->add(label: $this->section->title, url: route('webms.admin.section.index'));
        }

        return $bc->add(label: __('webms::labels.category_list'));
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
