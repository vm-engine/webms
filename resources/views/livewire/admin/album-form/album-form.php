<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Enums\AlbumType;
use VmEngine\WebMS\Livewire\Forms\AlbumFormObject;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsGalleryService;
use VmEngine\WebMS\Support\Abilities;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\WithAccessPicker;
use VmEngine\WebMS\Traits\WithFieldSchemaEditor;

new class extends Component
{
    use WithAccessPicker;
    use WithFieldSchemaEditor;

    public AlbumFormObject $form;

    #[Locked]
    public ?int $albumId = null;

    public function mount(?int $id = null): void
    {
        $this->albumId = $id;

        if ($id) {
            $album = app(CmsGalleryService::class)->findAlbumOrFailById($id);
            app(CmsAccessService::class)->authorizeManage($album, app(CmsAccessService::class)->abilityFor($album, 'update'));
            $this->form->setAlbum($album);
        } else {
            $this->form->initAccessForNew();
        }

    }

    public function title(): string
    {
        return $this->albumId ? __('webms::labels.edit_album') : __('webms::labels.add_album');
    }

    public function save(): void
    {
        if ($this->albumId) {
            $album = app(CmsGalleryService::class)->findAlbumOrFailById($this->albumId);
            app(CmsAccessService::class)->authorizeManage($album, app(CmsAccessService::class)->abilityFor($album, 'update'));
            $this->form->update();
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.album_updated'));
        } else {
            Abilities::authorize($this->form->type === 'banner' ? 'webms.gallery.banner.create' : 'webms.gallery.album.create');
            $this->form->store(auth()->id());
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.album_created'));
        }
        $this->redirect(route('webms.admin.album.index'), navigate: true);
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->form->customVarAllowAdd = $value;
    }

    #[Computed()]
    public function typeOptions(): array
    {
        return AlbumType::options();
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.album_list'), url: route('webms.admin.album.index'))
            ->add(label: $this->title());
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
