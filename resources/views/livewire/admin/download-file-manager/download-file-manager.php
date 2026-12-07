<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Files\WebmsFileStore;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsDownloadFile;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsDownloadService;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\HasCustomFieldValues;
use VmEngine\WebMS\Traits\WithCmsAccessChecks;

new class extends Component
{
    use HasCustomFieldValues;
    use WithCmsAccessChecks;

    #[Locked]
    public int $downloadId;

    public ?int $newFileId = null;

    public string $newFileUrl = '';

    public string $newFileTitle = '';

    public string $newFileDescription = '';

    /** @var array<int, array{key: string, label: string, value: string, editable: bool}> */
    public array $newFileCustomVars = [];

    public bool $newFileCustomVarAllowAdd = false;

    public function mount(int $downloadId): void
    {
        $this->downloadId = $downloadId;
        app(CmsDownloadService::class)->findOrFailById($downloadId);
        $this->fillCustomFields(new CmsDownloadFile(['download_id' => $downloadId]));
    }

    public function title(): string
    {
        return __('webms::labels.manage_files').': '.$this->download->title;
    }

    #[On('webms:file-selected')]
    public function onFileSelected(string $url, int $fileId, string $key = ''): void
    {
        app(CmsAccessService::class)->authorizeManage($this->download, 'webms.download.file.create');

        if ($key === '' || $key === 'download-add') {
            $this->newFileId = $fileId;
            $this->newFileUrl = $url;
        }
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->newFileCustomVarAllowAdd = $value;
    }

    public function addFile(): void
    {
        app(CmsAccessService::class)->authorizeManage($this->download, 'webms.download.file.create');

        $this->validate([
            'newFileUrl' => 'required|string',
            'newFileId' => ['required', 'integer', app(WebmsFileStore::class)->pickedRule()],
            ...$this->customFieldRules(),
        ], [], [
            'newFileUrl' => (string) __('webms::labels.file'),
            'newFileId' => (string) __('webms::labels.file'),
            ...$this->customFieldAttributes(),
        ]);

        $item = app(CmsDownloadService::class)->addFileToDownload($this->downloadId, [
            'file_id' => $this->newFileId,
            'title' => $this->newFileTitle ?: null,
            'description' => $this->newFileDescription ?: null,
            'config' => ['custom_var' => $this->newFileCustomVars, 'custom_var_allow_add' => $this->newFileCustomVarAllowAdd],
        ]);
        $this->saveCustomFields($item);

        $this->reset('newFileUrl', 'newFileTitle', 'newFileDescription', 'newFileCustomVars', 'newFileCustomVarAllowAdd');
        $this->fillCustomFields(new CmsDownloadFile(['download_id' => $this->downloadId]));
        $this->newFileId = null;
        unset($this->files);
        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.file_added'));
    }

    public function deleteFile(string $token): void
    {
        app(CmsAccessService::class)->authorizeManage($this->download, 'webms.download.file.delete');

        $id = CmsDownloadFile::validateDeleteToken($token);

        if ($id === false) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: __('webms::labels.invalid_delete_token'));

            return;
        }

        app(CmsDownloadService::class)->deleteFileInDownload($this->downloadId, (int) $id);
        unset($this->files);
        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.file_deleted'));
    }

    public function updateOrder(array $ids): void
    {
        app(CmsAccessService::class)->authorizeManage($this->download, 'webms.download.file.update');

        app(CmsDownloadService::class)->reorderFilesInDownload($this->downloadId, $ids);
        unset($this->files);
    }

    #[Computed()]
    public function download(): CmsDownload
    {
        return app(CmsDownloadService::class)->findOrFailById($this->downloadId);
    }

    #[Computed()]
    public function files()
    {
        return app(CmsDownloadService::class)->getDownloadFiles($this->downloadId);
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.download_list'), url: route('webms.admin.download.index'))
            ->add(label: $this->download->title, url: route('webms.admin.download.form', ['id' => $this->downloadId]))
            ->add(label: __('webms::labels.manage_files'));
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
