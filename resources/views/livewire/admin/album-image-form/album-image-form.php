<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Livewire\Forms\AlbumImageFormObject;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsGalleryService;
use VmEngine\WebMS\Support\Breadcrumbs;

new class extends Component
{
    public AlbumImageFormObject $form;

    #[Locked]
    public int $albumId;

    #[Locked]
    public int $imageId;

    public function mount(int $albumId, int $id): void
    {
        $this->albumId = $albumId;
        $this->imageId = $id;

        $image = app(CmsGalleryService::class)->findAlbumImageOrFailInAlbum($albumId, $id);
        app(CmsAccessService::class)->authorizeManage($image, 'webms.gallery.image.update');
        $this->form->setImage($image);

    }

    public function title(): string
    {
        return __('webms::labels.edit_image');
    }

    public function save(): void
    {
        app(CmsAccessService::class)->authorizeManage(
            app(CmsGalleryService::class)->findAlbumImageOrFailInAlbum($this->albumId, $this->imageId),
            'webms.gallery.image.update',
        );

        $this->form->update();
        $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.image_updated'));
        $this->redirect(route('webms.admin.album.images', ['albumId' => $this->albumId]), navigate: true);
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->form->customVarAllowAdd = $value;
    }

    #[Computed()]
    public function album(): CmsAlbum
    {
        return app(CmsGalleryService::class)->findAlbumOrFailById($this->albumId);
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.album_list'), icon: 'ph ph-images', url: route('webms.admin.album.index'))
            ->add(label: $this->album->title, url: route('webms.admin.album.form', ['id' => $this->albumId]))
            ->add(label: __('webms::labels.manage_images'), url: route('webms.admin.album.images', ['albumId' => $this->albumId]))
            ->add(label: $this->title());
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
