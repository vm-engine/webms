@if($article)
<div class="webms-article-viewer">
    <nav class="webms-breadcrumb" aria-label="{{ __('webms::labels.breadcrumb') }}">
        <ol class="webms-breadcrumb__list">
            <li class="webms-breadcrumb__item"><a href="{{ \VmEngine\WebMS\Support\CmsUrl::to('/') }}" class="webms-breadcrumb__link">{{ __('webms::labels.home') }}</a></li>
            <li class="webms-breadcrumb__item">
                <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($article->section) }}" class="webms-breadcrumb__link">{{ $article->section->translate('title') }}</a>
            </li>
            @if($article->category)
            <li class="webms-breadcrumb__item">
                <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($article->category) }}" class="webms-breadcrumb__link">{{ $article->category->translate('title') }}</a>
            </li>
            @endif
            <li class="webms-breadcrumb__item webms-breadcrumb__item--active" aria-current="page">{{ $article->translate('title') }}</li>
        </ol>
    </nav>

    <article class="webms-article">
        <header class="webms-article__header">
            @if($article->is_featured)
            <span class="webms-article__badge webms-article__badge--featured">{{ __('webms::labels.featured') }}</span>
            @endif

            <h1 class="webms-article__title">{{ $article->translate('title') }}</h1>

            <div class="webms-article__meta">
                @if($article->showsDate())
                <time class="webms-article__date" datetime="{{ $article->published_at?->toDateString() }}">
                    {{ $article->published_at?->translatedFormat('d F Y') }}
                </time>
                @endif
                @if($article->read_time > 0)
                <span class="webms-article__read-time">@if($article->showsDate())· @endif{{ __('webms::labels.min_read', ['minutes' => $article->read_time]) }}</span>
                @endif
                @if($article->creator)
                <span class="webms-article__author">@if($article->showsDate() || $article->read_time > 0)· @endif{{ $article->creator->name }}</span>
                @endif
            </div>

            @if($article->tags->isNotEmpty())
            <div class="webms-article__tags">
                @foreach($article->tags as $tag)
                <span class="webms-article__tag">{{ $tag->name }}</span>
                @endforeach
            </div>
            @endif
        </header>

        @if($article->cover_image)
        <div class="webms-article__cover">
            <img src="{{ $article->cover_image }}" alt="{{ $article->translate('title') }}" class="webms-article__cover-image" />
        </div>
        @endif

        @if($article->showsExcerpt() && $article->translate('excerpt'))
        <div class="webms-article__excerpt">
            <p>{{ $article->translate('excerpt') }}</p>
        </div>
        @endif

        <div class="webms-article__body">
            {!! $article->renderWithMediaGalleries('body') !!}
        </div>
    </article>
</div>
@endif
