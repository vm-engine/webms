@if ($sectionModel)
    @if ($template)
        @include($template, ['section' => $sectionModel, 'articles' => $articles, 'card' => $card] + $with)
    @elseif ($articles->isNotEmpty())
        @if ($bare)
            @foreach ($articles as $article)
                @if ($card)
                    @include($card, ['article' => $article, 'section' => $sectionModel])
                @else
                    @include('webms::components.widget.section-articles._default-card', ['article' => $article, 'section' => $sectionModel])
                @endif
            @endforeach
        @else
            <div class="webms-widget-articles webms-widget-articles--{{ $layout }} {{ $wrapperClass }}">
                <div class="webms-article-grid webms-article-grid--{{ $layout }} {{ $gridClass }}">
                    @foreach ($articles as $article)
                        @if ($card)
                            @include($card, ['article' => $article, 'section' => $sectionModel])
                        @else
                            @include('webms::components.widget.section-articles._default-card', ['article' => $article, 'section' => $sectionModel])
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    @endif
@endif
