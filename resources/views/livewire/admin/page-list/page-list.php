<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use VmEngine\WebMS\Concerns\RemembersQueryParams;
use VmEngine\WebMS\Concerns\WithListFilters;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsPageService;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\WithCmsAccessChecks;
use VmEngine\WebMS\WebMS;

new class extends Component
{
    use RemembersQueryParams, WithCmsAccessChecks, WithListFilters;

    /**
     * @return array<int, string>
     */
    protected function listFilters(): array
    {
        return ['filterStatus'];
    }

    #[Url()]
    public string $q = '';

    #[Url()]
    public string $filterStatus = '';

    protected function rememberedParams(): array
    {
        return ['q', 'filterStatus'];
    }

    public function title(): string
    {
        return __('webms::labels.page_list');
    }

    public function delete(string $token): void
    {
        try {
            app(CmsPageService::class)->deleteByToken(
                $token,
                fn (CmsPage $page) => app(CmsAccessService::class)->authorizeManage($page, 'webms.page.delete'),
            );
        } catch (Exception $e) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: $e->getMessage());

            return;
        }

        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.page_deleted'));
        unset($this->pageList);
    }

    /**
     * Persist a drag-sorted sibling group; $parentId null = root pages.
     *
     * @param  array<int, int|string>  $ids
     */
    public function updateOrder(?int $parentId, array $ids): void
    {
        $service = app(CmsPageService::class);
        abort_unless(($parentId !== null || WebMS::isDev()) && $this->canSortGroup($service->siblingsOf($parentId)), 403);

        $service->reorderChildren($parentId, array_map('intval', $ids));
        unset($this->pageList, $this->sortableGroups);
        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.order_saved'));
    }

    /**
     * A sibling group is sortable when it has 2+ pages and the user may update every one.
     *
     * @param  iterable<int, CmsPage>  $siblings
     */
    protected function canSortGroup(iterable $siblings): bool
    {
        $siblings = collect($siblings);

        return $siblings->count() > 1
            && $siblings->every(fn (CmsPage $page) => $this->canManage($page, 'webms.page.update'));
    }

    /**
     * Which sibling groups of the tree get drag handles, keyed by parent id or 'root'.
     * Root pages are dev-only (rarely reordered) and locked while a status filter hides some of them.
     *
     * @return array<int|string, bool>
     */
    #[Computed()]
    public function sortableGroups(): array
    {
        if ($this->isSearching) {
            return [];
        }

        $groups = ['root' => $this->filterStatus === '' && WebMS::isDev() && $this->canSortGroup($this->pageList)];

        foreach ($this->pageList as $root) {
            $groups[$root->id] = $this->canSortGroup($root->children);

            foreach ($root->children as $child) {
                $groups[$child->id] = $this->canSortGroup($child->children);
            }
        }

        return $groups;
    }

    #[Computed()]
    public function pageList(): Collection
    {
        return app(CmsPageService::class)->listForBackend(
            q: $this->q,
            status: $this->filterStatus !== '' ? $this->filterStatus : null,
        );
    }

    #[Computed()]
    public function isSearching(): bool
    {
        return ! empty($this->q) && strlen($this->q) > 2;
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

    /**
     * Badge colour for a page status.
     */
    public function statusColor(string $status): string
    {
        return match ($status) {
            'published' => 'success',
            'scheduled' => 'warning',
            default => 'gray',
        };
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(
            label: __('webms::labels.page_list'),
        );
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
