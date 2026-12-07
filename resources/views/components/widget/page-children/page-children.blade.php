@if($page)
<div class="webms-widget-page-children">
    <div class="webms-widget-page-children__header">
        @if($showTitle)
        <h2 class="webms-widget__heading">
            <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($page) }}" class="webms-widget__heading-link">{{ $page->translate('title') }}</a>
        </h2>
        @endif
        @if($showExcerpt && $page->translate('excerpt'))
        <p class="webms-widget-page-children__excerpt">{{ $page->translate('excerpt') }}</p>
        @endif
    </div>

    @if($children->isNotEmpty())
    <div class="webms-page__children-grid webms-page__children-grid--{{ $layout }}">
        @foreach($children as $child)
        <div class="webms-page-card">
            @if($showCover && $child->cover_image)
            <div class="webms-page-card__image">
                <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($child) }}" tabindex="-1" aria-hidden="true">
                    <img src="{{ $child->cover_image }}" alt="{{ $child->translate('title') }}" loading="lazy" />
                </a>
            </div>
            @endif
            <div class="webms-page-card__body">
                <h3 class="webms-page-card__title">
                    <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($child) }}" class="webms-page-card__link">{{ $child->translate('title') }}</a>
                </h3>
                @if($showExcerpt && $child->translate('excerpt'))
                <p class="webms-page-card__excerpt">{{ $child->translate('excerpt') }}</p>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endif
