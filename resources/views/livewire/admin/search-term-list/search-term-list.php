<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WebMS\Concerns\WithListFilters;
use VmEngine\WebMS\Models\CmsSearchTerm;
use VmEngine\WebMS\Services\CmsSearchTermService;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Support\CmsLocale;

new class extends Component
{
    use WithListFilters, WithPagination;

    /**
     * @return array<int, string>
     */
    protected function listFilters(): array
    {
        return ['locale'];
    }

    #[Url]
    public string $q = '';

    #[Url]
    public string $locale = '';

    #[Url]
    public int $perPage = 15;

    public function title(): string
    {
        return __('webms::labels.search_term_list');
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    public function toggleHidden(int $id): void
    {
        $this->authorizeAcl('webms.search_term.update');
        app(CmsSearchTermService::class)->toggleHidden($id);
        unset($this->terms);
    }

    public function delete(string $token): void
    {
        $this->authorizeAcl('webms.search_term.delete');
        $id = CmsSearchTerm::validateDeleteToken($token);

        if ($id === false) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: __('webms::labels.invalid_delete_token'));

            return;
        }

        app(CmsSearchTermService::class)->delete((int) $id);
        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.search_term_deleted'));
        unset($this->terms);
    }

    /**
     * @return LengthAwarePaginator<int, CmsSearchTerm>
     */
    #[Computed]
    public function terms(): LengthAwarePaginator
    {
        return app(CmsSearchTermService::class)->paginate(['q' => $this->q, 'locale' => $this->locale], $this->perPage);
    }

    /**
     * @return list<string>
     */
    #[Computed]
    public function locales(): array
    {
        return CmsLocale::all();
    }

    #[Computed]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.search_term_list'));
    }

    private function authorizeAcl(string $acl): void
    {
        $user = auth()->user();
        abort_unless($user instanceof Authorizable && $user->can($acl), 403);
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
