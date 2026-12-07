<div class="webms-category-index">
@if($category)
    <nav class="webms-breadcrumb" aria-label="{{ __('webms::labels.breadcrumb') }}">
        <ol class="webms-breadcrumb__list">
            <li class="webms-breadcrumb__item"><a href="{{ \VmEngine\WebMS\Support\CmsUrl::to('/') }}" class="webms-breadcrumb__link">{{ __('webms::labels.home') }}</a></li>
            <li class="webms-breadcrumb__item"><a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($category->section) }}" class="webms-breadcrumb__link">{{ $category->section->translate('title') }}</a></li>
            <li class="webms-breadcrumb__item webms-breadcrumb__item--active">{{ $category->translate('title') }}</li>
        </ol>
    </nav>

    <header class="webms-category__header">
        @if($category->cover_image)
        <div class="webms-category__cover">
            <img src="{{ $category->cover_image }}" alt="{{ $category->translate('title') }}" class="webms-category__cover-image" />
        </div>
        @endif
        <h1 class="webms-category__title">{{ $category->translate('title') }}</h1>
        @if($category->translate('description'))
        <div class="webms-category__description">{!! $category->translate('description') !!}</div>
        @endif
    </header>

    <x-webms::field-filters :filter="$fieldFilter" />

    <div class="webms-article-grid">
        @forelse($articles as $article)
        <article class="webms-article-card">
            @if($article->cover_image)
            <div class="webms-article-card__image">
                <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($article) }}" tabindex="-1" aria-hidden="true">
                    <img src="{{ $article->cover_image }}" alt="{{ $article->translate('title') }}" loading="lazy" />
                </a>
            </div>
            @endif
            <div class="webms-article-card__body">
                <h2 class="webms-article-card__title">
                    <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($article) }}" class="webms-article-card__link">{{ $article->translate('title') }}</a>
                </h2>
                @if($article->showsDate())
                <div class="webms-article-card__meta">
                    <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->translatedFormat('d F Y') }}</time>
                    @if($article->read_time > 0)
                    <span>· {{ __('webms::labels.min_read', ['minutes' => $article->read_time]) }}</span>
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
    <div class="webms-pagination">{{ $articles->links() }}</div>
    @endif
@endif
</div>
