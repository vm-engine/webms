<?php

declare(strict_types=1);

use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WebMS\Concerns\WithListFilters;
use VmEngine\WebMS\Livewire\Forms\MenuFormObject;
use VmEngine\WebMS\Services\CmsMenuService;
use VmEngine\WebMS\Support\Abilities;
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

    public MenuFormObject $form;

    #[Url()]
    public string $q = '';

    #[Url()]
    public int $limit = 15;

    public function title(): string
    {
        return __('webms::labels.menu_list');
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    #[On('load-menu')]
    public function loadMenu(int $id): void
    {
        $menu = app(CmsMenuService::class)->findMenuOrFailById($id);
        $this->form->setMenu($menu);
    }

    #[On('reset-menu-form')]
    public function resetForm(): void
    {
        $this->form->reset();
    }

    public function save(): void
    {
        Abilities::authorize($this->form->menu ? 'webms.menu.update' : 'webms.menu.create');

        if ($this->form->menu) {
            $this->form->update();
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.menu_updated'));
        } else {
            $this->form->store();
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.menu_created'));
        }
        Flux::modal('menu-form')->close();
        unset($this->menuList);
    }

    public function delete(string $token): void
    {
        Abilities::authorize('webms.menu.delete');

        try {
            app(CmsMenuService::class)->deleteMenuByToken($token);
        } catch (Exception $e) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: $e->getMessage());

            return;
        }

        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.menu_deleted'));
        unset($this->menuList);
    }

    #[Computed()]
    public function menuList()
    {
        return app(CmsMenuService::class)->paginateMenus(
            filters: ['q' => $this->q],
            perPage: $this->limit,
        );
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.menu_list'));
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
