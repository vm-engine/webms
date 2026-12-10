<?php

declare(strict_types=1);

use Livewire\Component;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsGalleryService;
use VmEngine\WebMS\Support\FrontendViewResolver;
use VmEngine\WebMS\Support\Robots;
use VmEngine\WebMS\Traits\WithFieldFilters;

new class extends Component
{
    use WithFieldFilters;

    public int $album_id;

    public ?CmsAlbum $album = null;

    public string $galleryUrl = '/gallery';

    public function mount(int $album_id): void
    {
        $this->album_id = $album_id;
        $this->album = app(CmsGalleryService::class)->findActiveNormalAlbumOrFailById(
            $album_id,
            ['images.file'],
        );

        app(CmsAccessService::class)->authorizeView($this->album);
        Robots::apply($this->album);

        // Derive the gallery index URL by stripping /{album-slug} from the current path
        $path = ltrim(request()->getPathInfo(), '/');
        $parts = explode('/', $path);
        if (count($parts) >= 2) {
            $this->galleryUrl = '/'.implode('/', array_slice($parts, 0, count($parts) - 1));
        }
    }

    public function title(): string
    {
        return $this->album?->translatedMetaTitle() ?? '';
    }

    public function description(): ?string
    {
        return $this->album?->translatedMetaDescription();
    }

    /**
     * The album's images (those with a file) as the lightbox payload.
     *
     * @return list<array{id: int, url: string, thumb: string, title: string, caption: string}>
     */
    private function lightboxImages(): array
    {
        return $this->album?->images
            ->filter(fn ($image) => $image->file)
            ->map(fn ($image) => [
                'id' => $image->id,
                'url' => $image->file->getUrl(),
                'thumb' => $image->file->getThumbnailUrl() ?: $image->file->getUrl(),
                'title' => $image->translate('title') ?? '',
                'caption' => $image->translate('caption') ?? '',
            ])
            ->values()
            ->all() ?? [];
    }

    public function render()
    {
        $filter = $this->fieldFilter($this->album);
        $this->album?->setRelation('images', $filter->apply($this->album->images()->with('file')->getQuery())->get());

        $template = FrontendViewResolver::view(
            $this->album?->resolveCustomView(),
            'webms::livewire.frontend.album-viewer.album-viewer',
        );

        return view($template, ['album' => $this->album, 'fieldFilter' => $filter, 'lightboxImages' => $this->lightboxImages()])
            ->title($this->title())
            ->layoutData(['description' => $this->description()])
            ->layout(FrontendViewResolver::layout($this->album?->resolveCustomLayout()));
    }
};
