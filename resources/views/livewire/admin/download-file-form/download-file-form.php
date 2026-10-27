<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Livewire\Forms\DownloadFileFormObject;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsDownloadService;
use VmEngine\WebMS\Support\Breadcrumbs;

new class extends Component
{
    public DownloadFileFormObject $form;

    #[Locked]
    public int $downloadId;

    #[Locked]
    public int $fileId;

    public function mount(int $downloadId, int $id): void
    {
        $this->downloadId = $downloadId;
        $this->fileId = $id;

        $file = app(CmsDownloadService::class)->findFileOrFailInDownload($downloadId, $id);
        app(CmsAccessService::class)->authorizeManage($file, 'webms.download.file.update');
        $this->form->setFile($file);

    }

    public function title(): string
    {
        return __('webms::labels.edit_file');
    }

    public function save(): void
    {
        app(CmsAccessService::class)->authorizeManage(
            app(CmsDownloadService::class)->findFileOrFailInDownload($this->downloadId, $this->fileId),
            'webms.download.file.update',
        );

        $this->form->update();
        $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.file_updated'));
        $this->redirect(route('webms.admin.download.files', ['downloadId' => $this->downloadId]), navigate: true);
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->form->customVarAllowAdd = $value;
    }

    #[Computed()]
    public function download(): CmsDownload
    {
        return app(CmsDownloadService::class)->findOrFailById($this->downloadId);
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.download_list'), icon: 'ph ph-download-simple', url: route('webms.admin.download.index'))
            ->add(label: $this->download->title, url: route('webms.admin.download.form', ['id' => $this->downloadId]))
            ->add(label: __('webms::labels.manage_files'), url: route('webms.admin.download.files', ['downloadId' => $this->downloadId]))
            ->add(label: $this->title());
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
