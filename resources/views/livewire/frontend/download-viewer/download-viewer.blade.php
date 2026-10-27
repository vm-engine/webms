<div class="webms-download-viewer">
@if($download)
    <nav class="webms-breadcrumb" aria-label="{{ __('webms::labels.breadcrumb') }}">
        <ol class="webms-breadcrumb__list">
            <li class="webms-breadcrumb__item"><a href="{{ \VmEngine\WebMS\Support\CmsUrl::to('/') }}" class="webms-breadcrumb__link">{{ __('webms::labels.home') }}</a></li>
            <li class="webms-breadcrumb__item"><a href="{{ $indexUrl }}" class="webms-breadcrumb__link">{{ __('webms::labels.downloads') }}</a></li>
            <li class="webms-breadcrumb__item webms-breadcrumb__item--active" aria-current="page">{{ $download->translate('title') }}</li>
        </ol>
    </nav>

    <header class="webms-download-viewer__header">
        <h1 class="webms-download-viewer__title">{{ $download->translate('title') }}</h1>
        @if($download->visibility->value !== 'public')
        <span class="webms-download-viewer__badge webms-download-viewer__badge--private">
            <span class="ph ph-lock"></span> {{ $download->visibility->label() }}
        </span>
        @endif
        @if($download->translate('description'))
        <div class="webms-download-viewer__description">{{ $download->translate('description') }}</div>
        @endif
    </header>

    <x-webms::field-filters :filter="$fieldFilter" />

    <div class="webms-download-list">
        @forelse($download->files as $file)
        <div class="webms-download-item" id="file-{{ $file->id }}">
            <div class="webms-download-item__icon">
                @if($file->file?->isImage())
                    <img src="{{ $file->file->getThumbnailUrl() }}" alt="" class="webms-download-item__thumb" />
                @else
                    <span class="ph ph-file webms-download-item__file-icon"></span>
                @endif
            </div>
            <div class="webms-download-item__info">
                <p class="webms-download-item__name">{{ $file->translate('title') ?: ($file->file?->original_name ?? $file->file?->filename ?? __('webms::labels.file')) }}</p>
                @if($file->translate('description'))
                <div class="webms-download-item__desc">{!! $file->renderWithMediaGalleries('description') !!}</div>
                @endif
                @if($file->file)
                <p class="webms-download-item__meta">
                    {{ strtoupper($file->file->extension) }} &bull; {{ $file->file->getHumanSize() }}
                </p>
                @endif
            </div>
            <div class="webms-download-item__action">
                @if($file->file)
                <a
                    href="{{ route('webms.download.stream', ['id' => $file->id]) }}"
                    class="webms-download-btn"
                    rel="nofollow"
                >
                    <span class="ph ph-download-simple"></span>
                    {{ __('webms::labels.download') }}
                </a>
                @else
                <span class="webms-download-btn webms-download-btn--disabled">
                    <span class="ph ph-prohibit"></span>
                    {{ __('webms::labels.unavailable') }}
                </span>
                @endif
            </div>
        </div>
        @empty
        <div class="webms-empty">{{ __('webms::labels.no_files') }}</div>
        @endforelse
    </div>
@endif
</div>
