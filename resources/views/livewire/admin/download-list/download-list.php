<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WebMS\Concerns\RemembersQueryParams;
use VmEngine\WebMS\Concerns\WithListFilters;
use VmEngine\WebMS\Enums\CmsVisibility;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsDownloadService;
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
        return ['filterStatus', 'filterVisibility'];
    }

    #[Url()]
    public string $q = '';

    #[Url()]
    public string $filterStatus = '';

    #[Url()]
    public string $filterVisibility = '';

    #[Url()]
    public int $limit = 15;

    #[Url()]
    public string $sort = 'sort_order';

    #[Url()]
    public string $sortDirection = 'asc';

    protected function rememberedParams(): array
    {
        return ['q', 'filterStatus', 'filterVisibility'];
    }

    public function title(): string
    {
        return __('webms::labels.download_list');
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
            app(CmsDownloadService::class)->deleteDownloadByToken(
                $token,
                fn (CmsDownload $item) => app(CmsAccessService::class)->authorizeManage($item, 'webms.download.category.delete'),
            );
        } catch (Exception $e) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: $e->getMessage());

            return;
        }

        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.download_deleted'));
        unset($this->downloadList);
    }

    #[Computed()]
    public function downloadList()
    {
        return app(CmsDownloadService::class)->paginate(
            filters: ['q' => $this->q, 'status' => $this->filterStatus, 'visibility' => $this->filterVisibility],
            sort: $this->sort,
            direction: $this->sortDirection,
            perPage: $this->limit,
        );
    }

    #[Computed()]
    public function statusOptions(): array
    {
        return [
            ['value' => '', 'label' => __('webms::labels.filter_any')],
            ['value' => 'active', 'label' => __('webms::labels.status_active')],
            ['value' => 'inactive', 'label' => __('webms::labels.status_inactive')],
        ];
    }

    #[Computed()]
    public function visibilityOptions(): array
    {
        return [
            ['value' => '', 'label' => __('webms::labels.filter_any')],
            ...CmsVisibility::options(),
        ];
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.download_list'));
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
