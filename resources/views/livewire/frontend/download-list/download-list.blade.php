<div class="webms-download-index">
    <nav class="webms-breadcrumb" aria-label="{{ __('webms::labels.breadcrumb') }}">
        <ol class="webms-breadcrumb__list">
            <li class="webms-breadcrumb__item"><a href="{{ \VmEngine\WebMS\Support\CmsUrl::to('/') }}" class="webms-breadcrumb__link">{{ __('webms::labels.home') }}</a></li>
            <li class="webms-breadcrumb__item webms-breadcrumb__item--active">{{ __('webms::labels.downloads') }}</li>
        </ol>
    </nav>

    <header class="webms-download-index__header">
        <h1 class="webms-download-index__title">{{ __('webms::labels.downloads') }}</h1>
    </header>

    <div class="webms-download-grid">
        @forelse($downloads as $download)
        <a
            href="{{ $indexUrl }}/{{ $download->slug }}"
            class="webms-download-card"
        >
            @if($download->cover_image)
            <div class="webms-download-card__image">
                <img
                    src="{{ $download->cover_image }}"
                    alt="{{ $download->translate('title') }}"
                    loading="lazy"
                />
            </div>
            @else
            <div class="webms-download-card__image webms-download-card__image--empty">
                <span class="ph ph-folder-open"></span>
            </div>
            @endif
            <div class="webms-download-card__body">
                <div class="webms-download-card__meta">
                    @if($download->visibility->value !== 'public')
                    <span class="webms-download-card__badge webms-download-card__badge--private">
                        <span class="ph ph-lock"></span> {{ $download->visibility->label() }}
                    </span>
                    @endif
                </div>
                <h2 class="webms-download-card__title">{{ $download->translate('title') }}</h2>
                @if($download->translate('description'))
                <p class="webms-download-card__desc">{{ $download->translate('description') }}</p>
                @endif
                <span class="webms-download-card__count">
                    {{ $download->files_count }} {{ __('webms::labels.files') }}
                </span>
            </div>
        </a>
        @empty
        <div class="webms-empty">{{ __('webms::labels.no_downloads') }}</div>
        @endforelse
    </div>
</div>
