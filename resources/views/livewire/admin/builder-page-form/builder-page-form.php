<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Access\Authorizable;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use VmEngine\WebMS\Livewire\Forms\BuilderPageFormObject;
use VmEngine\WebMS\Services\CmsBuilderPageService;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Support\CmsBuilderTemplates;
use VmEngine\WebMS\Support\CmsLocale;

new class extends Component
{
    public BuilderPageFormObject $form;

    #[Locked]
    public ?int $builderPageId = null;

    public function mount(?int $id = null): void
    {
        $this->builderPageId = $id;
        $this->authorizeAction();

        if ($id) {
            $this->form->setPage(app(CmsBuilderPageService::class)->findOrFailById($id));
        }
    }

    public function title(): string
    {
        return $this->builderPageId ? __('webms::builder.edit') : __('webms::builder.add');
    }

    public function primaryLocale(): string
    {
        return CmsLocale::primary();
    }

    public function save(): void
    {
        $this->authorizeAction();
        $creating = $this->builderPageId === null;
        $page = $this->form->save(auth()->id());

        $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::builder.saved'));

        if ($creating) {
            $this->redirect(route('webms.admin.builder.editor', ['id' => $page->id]));
        }
    }

    /**
     * @return array<string, string>
     */
    #[Computed()]
    public function templateOptions(): array
    {
        return array_map(fn (array $template): string => (string) __($template['name']), app(CmsBuilderTemplates::class)->all());
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::builder.list'), icon: 'ph ph-layout', url: route('webms.admin.builder.index'))
            ->add(label: $this->title());
    }

    private function authorizeAction(): void
    {
        $user = auth()->user();
        $ability = $this->builderPageId ? 'webms.builder.update' : 'webms.builder.create';

        if (! ($user instanceof Authorizable && $user->can($ability))) {
            abort(403);
        }
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
