<div class="webms-search-box">
    <form
        class="webms-search-box__form"
        role="search"
        method="get"
        action="{{ $this->searchUrl() }}"
        x-data="cmsSearchBox('webms-search-box-{{ $this->getId() }}')"
        @click.outside="close()"
        @keydown.escape="close()"
    >
        <input
            class="webms-search-box__input"
            type="search"
            name="q"
            maxlength="100"
            autocomplete="off"
            placeholder="{{ $placeholder ?: __('webms::labels.search') }}"
            aria-label="{{ __('webms::labels.search') }}"
            role="combobox"
            aria-autocomplete="list"
            aria-controls="webms-search-box-{{ $this->getId() }}"
            :aria-expanded="open ? 'true' : 'false'"
            :aria-activedescendant="activeId()"
            wire:model.live.debounce.300ms="q"
            @focus="show()"
            @keydown.arrow-down.prevent="move(1)"
            @keydown.arrow-up.prevent="move(-1)"
            @keydown.enter="choose($event)"
        />

        <ul
            class="webms-search-box__list"
            id="webms-search-box-{{ $this->getId() }}"
            role="listbox"
            x-ref="list"
            x-show="open"
            style="display: none"
        >
            @if (mb_strlen(trim($q)) >= 2)
                @foreach ($this->suggestions as $suggestion)
                    <li
                        class="webms-search-box__option"
                        id="webms-search-box-{{ $this->getId() }}-{{ $loop->index }}"
                        role="option"
                    >
                        <a href="{{ $suggestion->url }}">
                            @if ($suggestion->image)
                                <img class="webms-search-box__thumb" src="{{ $suggestion->image }}" alt="" loading="lazy" />
                            @endif
                            <span class="webms-search-box__type">{{ __('webms::labels.search_type_'.$suggestion->searchable_type) }}</span>
                            <span class="webms-search-box__title">{{ $suggestion->title }}</span>
                        </a>
                    </li>
                @endforeach
                <li
                    class="webms-search-box__see-all"
                    id="webms-search-box-{{ $this->getId() }}-all"
                    role="option"
                >
                    <a href="{{ $this->searchUrl(trim($q)) }}">{{ __('webms::labels.search_see_all', ['q' => trim($q)]) }}</a>
                </li>
            @elseif ($this->popular !== [])
                <li class="webms-search-box__heading" role="presentation">{{ __('webms::labels.popular_searches') }}</li>
                @foreach ($this->popular as $term)
                    <li
                        class="webms-search-box__popular"
                        id="webms-search-box-{{ $this->getId() }}-p{{ $loop->index }}"
                        role="option"
                    >
                        <a href="{{ $this->searchUrl($term) }}">{{ $term }}</a>
                    </li>
                @endforeach
            @endif
        </ul>
    </form>
</div>
