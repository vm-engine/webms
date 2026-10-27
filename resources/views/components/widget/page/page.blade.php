@if ($page)
    @if ($template)
        @include($template, ['page' => $page] + $with)
    @elseif ($bare)
        @if ($showTitle)
            <h2 class="webms-widget-page__title">{{ $page->translate('title') }}</h2>
        @endif
        @if ($showCover && $page->cover_image)
            <div class="webms-widget-page__cover">
                <img src="{{ $page->cover_image }}" alt="{{ $page->translate('title') }}" class="webms-widget-page__cover-image" loading="lazy" />
            </div>
        @endif
        <div class="webms-page__body">
            {!! $page->renderWithMediaGalleries('body') !!}
        </div>
    @else
        <div class="webms-widget-page {{ $wrapperClass }}">
            @if ($showTitle)
                <h2 class="webms-widget-page__title">{{ $page->translate('title') }}</h2>
            @endif
            @if ($showCover && $page->cover_image)
                <div class="webms-widget-page__cover">
                    <img src="{{ $page->cover_image }}" alt="{{ $page->translate('title') }}" class="webms-widget-page__cover-image" loading="lazy" />
                </div>
            @endif
            <div class="webms-page__body">
                {!! $page->renderWithMediaGalleries('body') !!}
            </div>
        </div>
    @endif
@endif
