<div class="webms-gallery-index">
    <nav class="webms-breadcrumb" aria-label="{{ __('webms::labels.breadcrumb') }}">
        <ol class="webms-breadcrumb__list">
            <li class="webms-breadcrumb__item"><a href="{{ \VmEngine\WebMS\Support\CmsUrl::to('/') }}" class="webms-breadcrumb__link">{{ __('webms::labels.home') }}</a></li>
            <li class="webms-breadcrumb__item webms-breadcrumb__item--active">{{ __('webms::labels.gallery') }}</li>
        </ol>
    </nav>

    <header class="webms-gallery-index__header">
        <h1 class="webms-gallery-index__title">{{ __('webms::labels.gallery') }}</h1>
    </header>

    <div class="webms-gallery-grid">
        @forelse($albums as $album)
        <a
            href="{{ \VmEngine\WebMS\Support\CmsUrl::to($album) }}"
            class="webms-gallery-album-card"
        >
            @if($album->cover_image)
            <div class="webms-gallery-album-card__image">
                <img
                    src="{{ $album->cover_image }}"
                    alt="{{ $album->translate('title') }}"
                    loading="lazy"
                />
            </div>
            @else
            <div class="webms-gallery-album-card__image webms-gallery-album-card__image--empty">
                <span class="ph ph-images"></span>
            </div>
            @endif
            <div class="webms-gallery-album-card__body">
                <h2 class="webms-gallery-album-card__title">{{ $album->translate('title') }}</h2>
                @if($album->translate('description'))
                <p class="webms-gallery-album-card__desc">{{ $album->translate('description') }}</p>
                @endif
                <span class="webms-gallery-album-card__count">
                    {{ $album->images->count() }} {{ __('webms::labels.photos') }}
                </span>
            </div>
        </a>
        @empty
        <div class="webms-empty">{{ __('webms::labels.no_albums') }}</div>
        @endforelse
    </div>
</div>
