@if ($albumRecord && $images->isNotEmpty())
    @if ($template)
        @include($template, ['images' => $images, 'album' => $albumRecord] + $with)
    @elseif ($bare)
        @foreach ($images as $image)
            @if ($card)
                @include($card, ['image' => $image, 'album' => $albumRecord] + $with)
            @else
                @include('webms::components.widget.gallery._default-card', ['image' => $image, 'album' => $albumRecord, 'showTitle' => $showTitle, 'showCaption' => $showCaption])
            @endif
        @endforeach
    @else
        <div class="webms-widget-gallery {{ $wrapperClass }}">
            @if ($showAlbumTitle)
                <h2 class="webms-widget__heading">
                    <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($albumRecord) }}" class="webms-widget__heading-link">{{ $albumRecord->translate('title') }}</a>
                </h2>
            @endif
            <div class="webms-gallery-grid {{ $gridClass }}">
                @foreach ($images as $image)
                    @if ($card)
                        @include($card, ['image' => $image, 'album' => $albumRecord] + $with)
                    @else
                        @include('webms::components.widget.gallery._default-card', ['image' => $image, 'album' => $albumRecord, 'showTitle' => $showTitle, 'showCaption' => $showCaption])
                    @endif
                @endforeach
            </div>
        </div>
    @endif
@endif
