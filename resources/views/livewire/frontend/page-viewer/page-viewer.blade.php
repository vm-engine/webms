@if($page)
<div @class(['webms-page-viewer', 'webms-page-viewer--with-submenu' => $this->submenu])>
    @if(($page->config['show_breadcrumb'] ?? true) && $page->parent_id)
    <nav class="webms-breadcrumb" aria-label="{{ __('webms::labels.breadcrumb') }}">
        <ol class="webms-breadcrumb__list">
            <li class="webms-breadcrumb__item"><a href="{{ \VmEngine\WebMS\Support\CmsUrl::to('/') }}" class="webms-breadcrumb__link">{{ __('webms::labels.home') }}</a></li>
            @if($page->parent)
            <li class="webms-breadcrumb__item"><a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($page->parent) }}" class="webms-breadcrumb__link">{{ $page->parent->translate('title') }}</a></li>
            @endif
            <li class="webms-breadcrumb__item webms-breadcrumb__item--active" aria-current="page">{{ $page->translate('title') }}</li>
        </ol>
    </nav>
    @endif

    @if($this->submenu)
    <nav class="webms-submenu" aria-label="{{ $this->submenu['owner']->translate('title') }}">
        <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($this->submenu['owner']) }}"
           @class(['webms-submenu__link', 'webms-submenu__link--overview', 'webms-submenu__link--active' => $this->submenu['owner']->is($page)])
           @if($this->submenu['owner']->is($page)) aria-current="page" @endif>{{ $this->submenu['owner']->translate('title') }}</a>
        <ul class="webms-submenu__list">
            @foreach($this->submenu['items'] as $item)
            <li>
                <a href="{{ $this->submenuUrl($this->submenu['owner'], $item) }}"
                   @class(['webms-submenu__link', 'webms-submenu__link--active' => $item->is($page)])
                   @if($item->is($page)) aria-current="page" @endif>{{ $item->translate('title') }}</a>
            </li>
            @endforeach
        </ul>
    </nav>
    @endif

    <div class="webms-page-viewer__main">
        <article class="webms-page">
            @if($page->config['show_title'] ?? true)
            <header class="webms-page__header">
                <h1 class="webms-page__title">{{ $page->translate('title') }}</h1>
            </header>
            @endif

            @if(($page->config['show_excerpt'] ?? false) && $page->translate('excerpt'))
            <p class="webms-page__excerpt">{{ $page->translate('excerpt') }}</p>
            @endif

            @if($page->cover_image)
            <div class="webms-page__cover">
                <img src="{{ $page->cover_image }}" alt="{{ $page->translate('title') }}" class="webms-page__cover-image" />
            </div>
            @endif

            <div class="webms-page__body">
                {!! $page->renderWithMediaGalleries('body') !!}
            </div>
        </article>

        @if($page->childrenDisplay() === 'cards')
        <x-webms::field-filters :filter="$fieldFilter" />
        @endif

        @if($page->childrenDisplay() === 'cards' && $page->children->isNotEmpty())
        <section class="webms-page__children">
            <h2 class="webms-page__children-title">{{ __('webms::labels.subpages') }}</h2>
            <div class="webms-page__children-grid webms-page__children-grid--{{ $page->config['children_layout'] ?? 'grid' }}">
                @foreach($page->children as $child)
                <div class="webms-page-card">
                    @if($child->cover_image)
                    <div class="webms-page-card__image">
                        <img src="{{ $child->cover_image }}" alt="{{ $child->translate('title') }}" loading="lazy" />
                    </div>
                    @endif
                    <div class="webms-page-card__body">
                        <h3 class="webms-page-card__title">
                            <a href="{{ \VmEngine\WebMS\Support\CmsUrl::to($child) }}" class="webms-page-card__link">{{ $child->translate('title') }}</a>
                        </h3>
                        @if($child->translate('excerpt'))
                        <p class="webms-page-card__excerpt">{{ $child->translate('excerpt') }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @elseif($page->childrenDisplay() === 'one_page' && $page->children->isNotEmpty())
        <div class="webms-page__sections">
            @foreach($page->children as $child)
            <section class="webms-page-section" id="{{ $child->childAnchor() }}">
                <h2 class="webms-page-section__title">{{ $child->translate('title') }}</h2>
                <div class="webms-page__body">{!! $child->renderWithMediaGalleries('body') !!}</div>
            </section>
            @endforeach
        </div>
        @endif
    </div>
</div>
@else
<div class="webms-not-found">
    <p>{{ __('webms::labels.page_not_found') }}</p>
</div>
@endif
