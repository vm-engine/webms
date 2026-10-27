<div class="webms-media-gallery webms-media-gallery--grid">
    @foreach ($slides as $slide)
        <figure class="webms-media-gallery__item">
            <a
                href="{{ $slide['url'] }}"
                target="_blank"
                rel="noopener"
            >
                <img
                    class="webms-media-gallery__image"
                    src="{{ $slide['url'] }}"
                    alt="{{ $slide['alt'] }}"
                    loading="lazy"
                />
            </a>
            @if ($slide['caption'] !== '')
                <figcaption class="webms-media-gallery__caption">{{ $slide['caption'] }}</figcaption>
            @endif
        </figure>
    @endforeach
</div>
