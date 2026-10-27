<div class="webms-search">
    <form
        class="webms-search__form"
        role="search"
        wire:submit.prevent
    >
        <label
            class="webms-search__label"
            for="webms-search-q"
        >{{ __('webms::labels.search') }}</label>
        <input
            class="webms-search__input"
            id="webms-search-q"
            type="search"
            maxlength="100"
            autocomplete="off"
            wire:model.live.debounce.400ms="q"
        />
    </form>

    @if ($this->rateLimited)
        <p class="webms-search__notice" role="status">{{ __('webms::labels.search_rate_limited') }}</p>
    @elseif ($results === null)
        @if ($this->popular !== [])
            <div class="webms-search__popular">
                <h2 class="webms-search__popular-title">{{ __('webms::labels.popular_searches') }}</h2>
                @foreach ($this->popular as $term)
                    <button class="webms-search__chip" type="button" wire:click="$set('q', '{{ addslashes($term) }}')">{{ $term }}</button>
                @endforeach
            </div>
        @endif
    @else
        <nav class="webms-search__tabs" aria-label="{{ __('webms::labels.search_filter') }}">
            @foreach (['' => 'all', ...array_combine(array_keys(\VmEngine\WebMS\Services\CmsSearchService::FILTERS), array_keys(\VmEngine\WebMS\Services\CmsSearchService::FILTERS))] as $value => $key)
                <button
                    class="webms-search__tab {{ $type === $value ? 'webms-search__tab--active' : '' }}"
                    type="button"
                    aria-pressed="{{ $type === $value ? 'true' : 'false' }}"
                    wire:click="$set('type', '{{ $value }}')"
                >
                    {{ __('webms::labels.search_filter_'.$key) }}
                    <span class="webms-search__tab-count" data-count="{{ $this->counts[$key] ?? 0 }}">{{ $this->counts[$key] ?? 0 }}</span>
                </button>
            @endforeach
        </nav>

        @forelse ($results as $result)
            <article class="webms-search-result">
                @if ($result->image)
                    <img class="webms-search-result__image" src="{{ $result->image }}" alt="" loading="lazy" />
                @endif
                <div class="webms-search-result__body">
                    <span class="webms-search-result__type">{{ __('webms::labels.search_type_'.$result->searchable_type) }}</span>
                    <h3 class="webms-search-result__title">
                        <a href="{{ $result->url }}">{{ \VmEngine\WebMS\Services\CmsSearchService::highlight($result->title, $this->term()) }}</a>
                    </h3>
                    <p class="webms-search-result__snippet">{{ \VmEngine\WebMS\Services\CmsSearchService::highlight(\VmEngine\WebMS\Services\CmsSearchService::snippet($result->excerpt ?: $result->content, $this->term()), $this->term()) }}</p>
                    @if ($result->parent_label)
                        <p class="webms-search-result__parent">{{ __('webms::labels.search_in', ['parent' => $result->parent_label]) }}</p>
                    @endif
                    @if ($result->published_at)
                        <time class="webms-search-result__date" datetime="{{ $result->published_at->toDateString() }}">{{ $result->published_at->translatedFormat('d F Y') }}</time>
                    @endif
                </div>
            </article>
        @empty
            <p class="webms-search__empty">{{ __('webms::labels.search_no_results', ['q' => $this->term()]) }}</p>
        @endforelse

        {{ $results->links() }}
    @endif
</div>
