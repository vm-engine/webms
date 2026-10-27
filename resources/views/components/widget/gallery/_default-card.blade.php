@if ($image->file)
    <figure class="webms-gallery-card">
        <img src="{{ $image->file->getUrl() }}" alt="{{ $image->translate('title') ?? '' }}" loading="lazy" class="webms-gallery-card__image" />
        @if (($showTitle ?? true) && $image->translate('title'))
            <figcaption class="webms-gallery-card__title">{{ $image->translate('title') }}</figcaption>
        @endif
        @if (($showCaption ?? true) && $image->translate('caption'))
            <p class="webms-gallery-card__caption">{{ $image->translate('caption') }}</p>
        @endif
    </figure>
@endif
