<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WebMS\Concerns\WithListFilters;
use VmEngine\WebMS\Models\CmsBuilderPage;
use VmEngine\WebMS\Services\CmsBuilderPageService;
use VmEngine\WebMS\Support\Breadcrumbs;

new class extends Component
{
    use WithListFilters, WithPagination;

    /**
     * @return array<int, string>
     */
    protected function listFilters(): array
    {
        return [];
    }

    #[Url()]
    public string $q = '';

    #[Url()]
    public int $limit = 25;

    public function title(): string
    {
        return __('webms::builder.list');
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    public function delete(string $token): void
    {
        $user = auth()->user();
        if (! ($user instanceof Authorizable && $user->can('webms.builder.delete'))) {
            abort(403);
        }

        try {
            app(CmsBuilderPageService::class)->deleteByToken($token);
        } catch (Exception $e) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: $e->getMessage());

            return;
        }

        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::builder.deleted'));
        unset($this->pages);
    }

    /**
     * @return LengthAwarePaginator<int, CmsBuilderPage>
     */
    #[Computed()]
    public function pages(): LengthAwarePaginator
    {
        return app(CmsBuilderPageService::class)->paginate(['q' => $this->q], $this->limit);
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::builder.list'));
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
