<?php

declare(strict_types=1);

use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Modelable;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use VmEngine\FileManager\Config\FmConfig;
use VmEngine\FileManager\Enums\FmAction;
use VmEngine\FileManager\Models\FmFile;
use VmEngine\WebMS\Files\WebmsFileStore;
use VmEngine\WebMS\WebMS;

/**
 * A file form field that binds a URL (wire:model). Uses vm-engine/file-manager's
 * picker when it is enabled, else a native upload stored by WebMS.
 *
 * With `record`, the chosen file also becomes a WebmsFile and is announced as
 * `webms:file-selected` { url, fileId (WebmsFile id), key } for screens that
 * store file records (album images, download files, media galleries).
 */
new class extends Component
{
    use WithFileUploads;

    #[Modelable]
    public string $value = '';

    public string $label = '';

    #[Locked]
    public string $accept = '*';

    #[Locked]
    public string $folder = '';

    #[Locked]
    public string $pickerKey = '';

    #[Locked]
    public bool $record = false;

    /** @var mixed */
    public $upload = null;

    #[Computed]
    public function usesFileManager(): bool
    {
        return WebMS::fileManagerEnabled();
    }

    #[Computed]
    public function isImage(): bool
    {
        return preg_match('/\.(jpe?g|png|gif|webp|svg|avif)$/i', parse_url($this->value, PHP_URL_PATH) ?: '') === 1;
    }

    /**
     * Extensions offered by the file dialog and named in the hint; the server checks again.
     *
     * @return list<string>
     */
    #[Computed]
    public function allowedTypes(): array
    {
        if ($this->accept === 'image/*') {
            return ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        }

        if (str_starts_with($this->accept, '.')) {
            return array_map(fn (string $type): string => ltrim(trim($type), '.'), explode(',', $this->accept));
        }

        return [];
    }

    #[Computed]
    public function inputId(): string
    {
        return 'webms-file-'.$this->getId();
    }

    public function updatedUpload(): void
    {
        $this->resetErrorBag('upload');

        try {
            $file = app(WebmsFileStore::class)->fromUpload($this->upload, $this->accept);
        } catch (ValidationException $e) {
            $this->addError('upload', $e->validator->errors()->first('file'));
            $this->upload = null;

            return;
        }

        $this->upload = null;
        $this->value = $file->getUrl();

        if ($this->record) {
            $this->dispatch('webms:file-selected', url: $file->getUrl(), fileId: $file->id, key: $this->pickerKey);
        }
    }

    #[On('fm:file-selected')]
    public function onFileManagerPick(string $url, string $path, int $fileId, string $key = ''): void
    {
        if (! $this->record || ! $this->usesFileManager || $key !== $this->pickerKey) {
            return;
        }

        $picked = FmFile::active()->findOrFail($fileId);
        $user = auth()->user();
        abort_unless($user !== null && FmConfig::canUserDo($user, $picked->folder_path, FmAction::Read), 403);

        $file = app(WebmsFileStore::class)->fromFileManager($fileId);

        $this->dispatch('webms:file-selected', url: $file->getUrl(), fileId: $file->id, key: $this->pickerKey);
    }

    public function clear(): void
    {
        $this->value = '';
    }

    public function render(): View
    {
        return $this->view();
    }
};
