<div class="webms-section-index">
@if($section)
    <header class="webms-section__header">
        @if($section->cover_image)
        <div class="webms-section__cover">
            <img src="{{ $section->cover_image }}" alt="{{ $section->translate('title') }}" class="webms-section__cover-image" />
        </div>
        @endif
        <h1 class="webms-section__title">{{ $section->translate('title') }}</h1>
        @if($section->translate('description'))
        <div class="webms-section__description">{!! $section->translate('description') !!}</div>
        @endif
    </header>

    @if($section->categories->isNotEmpty())
    <nav class="webms-section__categories">
        @foreach($section->categories->where('status', 'published') as $cat)
        <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($cat) }}" class="webms-section__category-link">{{ $cat->translate('title') }}</a>
        @endforeach
    </nav>
    @endif

    <x-webms::field-filters :filter="$fieldFilter" />

    <div class="webms-article-grid">
        @forelse($articles as $article)
        <article class="webms-article-card">
            @if(($section->config['show_thumbnail'] ?? true) && $article->cover_image)
            <div class="webms-article-card__image">
                <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($article) }}" tabindex="-1" aria-hidden="true">
                    <img src="{{ $article->cover_image }}" alt="{{ $article->translate('title') }}" loading="lazy" />
                </a>
            </div>
            @endif
            <div class="webms-article-card__body">
                @if($article->is_featured)
                <span class="webms-article-card__featured">{{ __('webms::labels.featured') }}</span>
                @endif
                <h2 class="webms-article-card__title">
                    <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($article) }}" class="webms-article-card__link">{{ $article->translate('title') }}</a>
                </h2>
                @if($article->showsDate())
                <div class="webms-article-card__meta">
                    <time datetime="{{ $article->published_at?->toDateString() }}">
                        {{ $article->published_at?->translatedFormat('d F Y') }}
                    </time>
                    @if($article->read_time > 0)
                    <span class="webms-article-card__read-time">· {{ __('webms::labels.min_read', ['minutes' => $article->read_time]) }}</span>
                    @endif
                </div>
                @endif
                @if($article->translate('excerpt'))
                <p class="webms-article-card__excerpt">{{ $article->translate('excerpt') }}</p>
                @endif
            </div>
        </article>
        @empty
        <div class="webms-empty">{{ __('webms::labels.no_articles') }}</div>
        @endforelse
    </div>

    @if($articles->hasPages())
    <div class="webms-pagination">
        {{ $articles->links() }}
    </div>
    @endif
@endif
</div>
