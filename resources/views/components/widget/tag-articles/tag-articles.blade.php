@if($articles->isNotEmpty())
<div class="webms-widget-articles webms-widget-articles--{{ $layout }}">
    @if($tagModels->isNotEmpty())
    <div class="webms-widget-tag-labels">
        @foreach($tagModels as $tag)
        <span class="webms-article__tag">{{ $tag->name }}</span>
        @endforeach
    </div>
    @endif

    <div class="webms-article-grid webms-article-grid--{{ $layout }}">
        @foreach($articles as $article)
        <article class="webms-article-card">
            @if($showCover && $article->cover_image)
            <div class="webms-article-card__image">
                <a href="{{ $article->section ? \VmEngine\WebMS\Support\CmsUrl::to($article) : '#' }}" tabindex="-1" aria-hidden="true">
                    <img src="{{ $article->cover_image }}" alt="{{ $article->translate('title') }}" loading="lazy" />
                </a>
            </div>
            @endif
            <div class="webms-article-card__body">
                @if($showSection && $article->section)
                <div class="webms-article-card__section">
                    <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($article->section) }}" class="webms-article-card__section-link">{{ $article->section->translate('title') }}</a>
                </div>
                @endif
                <h3 class="webms-article-card__title">
                    <a href="{{ $article->section ? \VmEngine\WebMS\Support\CmsUrl::to($article) : '#' }}" class="webms-article-card__link">{{ $article->translate('title') }}</a>
                </h3>
                @if($showDate && $article->showsDate() && $article->published_at)
                <div class="webms-article-card__meta">
                    <time datetime="{{ $article->published_at->toDateString() }}">
                        {{ $article->published_at->translatedFormat('d F Y') }}
                    </time>
                    @if($article->read_time > 0)
                    <span class="webms-article-card__read-time">· {{ __('webms::labels.min_read', ['minutes' => $article->read_time]) }}</span>
                    @endif
                </div>
                @endif
                @if($showExcerpt && $article->translate('excerpt'))
                <p class="webms-article-card__excerpt">{{ $article->translate('excerpt') }}</p>
                @endif
            </div>
        </article>
        @endforeach
    </div>
</div>
@endif
