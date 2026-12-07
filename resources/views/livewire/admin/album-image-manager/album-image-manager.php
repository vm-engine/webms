<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Files\WebmsFileStore;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsAlbumImage;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsGalleryService;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\HasCustomFieldValues;
use VmEngine\WebMS\Traits\WithCmsAccessChecks;

new class extends Component
{
    use HasCustomFieldValues;
    use WithCmsAccessChecks;

    #[Locked]
    public int $albumId;

    public string $newImageUrl = '';

    public ?int $newFileId = null;

    public string $newImageTitle = '';

    public string $newImageCaption = '';

    /** @var array<int, array{key: string, label: string, value: string, editable: bool}> */
    public array $newImageCustomVars = [];

    public bool $newImageCustomVarAllowAdd = false;

    public function mount(int $albumId): void
    {
        $this->albumId = $albumId;
        app(CmsGalleryService::class)->findAlbumOrFailById($albumId);
        $this->fillCustomFields(new CmsAlbumImage(['album_id' => $albumId]));
    }

    public function title(): string
    {
        return __('webms::labels.manage_images').': '.$this->album->title;
    }

    #[On('webms:file-selected')]
    public function onFileSelected(string $url, int $fileId, string $key = ''): void
    {
        app(CmsAccessService::class)->authorizeManage($this->album, 'webms.gallery.image.create');

        if ($key === '' || $key === 'album-add') {
            $this->newFileId = $fileId;
        }
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->newImageCustomVarAllowAdd = $value;
    }

    public function addImage(): void
    {
        app(CmsAccessService::class)->authorizeManage($this->album, 'webms.gallery.image.create');

        $this->validate([
            'newImageUrl' => 'required|string',
            'newFileId' => ['required', 'integer', app(WebmsFileStore::class)->pickedRule()],
            ...$this->customFieldRules(),
        ], [], [
            'newImageUrl' => (string) __('webms::labels.image'),
            'newFileId' => (string) __('webms::labels.file'),
            ...$this->customFieldAttributes(),
        ]);

        $item = app(CmsGalleryService::class)->addImageToAlbum($this->albumId, [
            'file_id' => $this->newFileId,
            'title' => $this->newImageTitle ?: null,
            'caption' => $this->newImageCaption ?: null,
            'config' => ['custom_var' => $this->newImageCustomVars, 'custom_var_allow_add' => $this->newImageCustomVarAllowAdd],
        ]);
        $this->saveCustomFields($item);

        $this->reset('newImageUrl', 'newImageTitle', 'newImageCaption', 'newImageCustomVars', 'newImageCustomVarAllowAdd');
        $this->fillCustomFields(new CmsAlbumImage(['album_id' => $this->albumId]));
        $this->newFileId = null;
        unset($this->images);
        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.image_added'));
    }

    public function deleteImage(string $token): void
    {
        app(CmsAccessService::class)->authorizeManage($this->album, 'webms.gallery.image.delete');

        $id = CmsAlbumImage::validateDeleteToken($token);

        if ($id === false) {
            $this->dispatch('ui-notify', variant: 'danger', title: 'Error', message: __('webms::labels.invalid_delete_token'));

            return;
        }

        app(CmsGalleryService::class)->deleteImageInAlbum($this->albumId, (int) $id);
        unset($this->images);
        $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.image_deleted'));
    }

    public function updateOrder(array $ids): void
    {
        app(CmsAccessService::class)->authorizeManage($this->album, 'webms.gallery.image.update');

        app(CmsGalleryService::class)->reorderImagesInAlbum($this->albumId, $ids);
        unset($this->images);
    }

    #[Computed()]
    public function album(): CmsAlbum
    {
        return app(CmsGalleryService::class)->findAlbumOrFailById($this->albumId);
    }

    #[Computed()]
    public function images()
    {
        return app(CmsGalleryService::class)->getAlbumImages($this->albumId);
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.album_list'), url: route('webms.admin.album.index'))
            ->add(label: $this->album->title, url: route('webms.admin.album.form', ['id' => $this->albumId]))
            ->add(label: __('webms::labels.manage_images'));
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
