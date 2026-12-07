<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Livewire\Forms\DownloadFormObject;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsDownloadService;
use VmEngine\WebMS\Support\Abilities;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\WithAccessPicker;
use VmEngine\WebMS\Traits\WithFieldSchemaEditor;

new class extends Component
{
    use WithAccessPicker;
    use WithFieldSchemaEditor;

    public DownloadFormObject $form;

    #[Locked]
    public ?int $downloadId = null;

    public function mount(?int $id = null): void
    {
        $this->downloadId = $id;

        if ($id) {
            $download = app(CmsDownloadService::class)->findOrFailById($id);
            app(CmsAccessService::class)->authorizeManage($download, 'webms.download.category.update');
            $this->form->setDownload($download);
        } else {
            $this->form->initAccessForNew();
        }

    }

    public function title(): string
    {
        return $this->downloadId ? __('webms::labels.edit_download') : __('webms::labels.add_download');
    }

    public function save(): void
    {
        if ($this->downloadId) {
            $download = app(CmsDownloadService::class)->findOrFailById($this->downloadId);
            app(CmsAccessService::class)->authorizeManage($download, 'webms.download.category.update');
            $this->form->update();
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.download_updated'));
        } else {
            Abilities::authorize('webms.download.category.create');
            $this->form->store(auth()->id());
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.download_created'));
        }
        $this->redirect(route('webms.admin.download.index'), navigate: true);
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->form->customVarAllowAdd = $value;
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.download_list'), url: route('webms.admin.download.index'))
            ->add(label: $this->title());
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
