<?php

declare(strict_types=1);

use Livewire\Component;
use VmEngine\WebMS\Services\CmsGalleryService;
use VmEngine\WebMS\Support\FrontendViewResolver;

new class extends Component
{
    public ?string $custom_view = null;

    public ?string $custom_layout = null;

    public function mount(?string $custom_view = null, ?string $custom_layout = null): void
    {
        $this->custom_view = $custom_view;
        $this->custom_layout = $custom_layout;
    }

    public function render()
    {
        $albums = app(CmsGalleryService::class)->getActiveNormalAlbums(['images']);

        $template = FrontendViewResolver::view(
            $this->custom_view,
            'webms::livewire.frontend.gallery-list.gallery-list',
        );

        return view($template, ['albums' => $albums])
            ->title(__('webms::labels.gallery'))
            ->layout(FrontendViewResolver::layout($this->custom_layout));
    }
};
