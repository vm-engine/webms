<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Livewire\Forms\SectionFormObject;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsArticleService;
use VmEngine\WebMS\Support\Abilities;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\WithAccessPicker;
use VmEngine\WebMS\Traits\WithFieldSchemaEditor;

new class extends Component
{
    use WithAccessPicker;
    use WithFieldSchemaEditor;

    public SectionFormObject $form;

    #[Locked]
    public ?int $sectionId = null;

    public function mount(?int $id = null): void
    {
        $this->sectionId = $id;

        if ($id) {
            $section = app(CmsArticleService::class)->findSectionOrFailById($id);
            app(CmsAccessService::class)->authorizeManage($section, 'webms.article.section.update');
            $this->form->setSection($section);
        } else {
            $this->form->initAccessForNew();
        }

    }

    public function title(): string
    {
        return $this->sectionId
            ? __('webms::labels.edit_section')
            : __('webms::labels.add_section');
    }

    public function save(): void
    {
        if ($this->sectionId) {
            app(CmsAccessService::class)->authorizeManage(
                app(CmsArticleService::class)->findSectionOrFailById($this->sectionId),
                'webms.article.section.update',
            );
            $this->form->update();
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.section_updated'));
        } else {
            Abilities::authorize('webms.article.section.create');
            $this->form->store(auth()->id());
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.section_created'));
        }
        $this->redirect(route('webms.admin.section.index'), navigate: true);
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->form->customVarAllowAdd = $value;
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.section_list'), url: route('webms.admin.section.index'))
            ->add(label: $this->title());
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
