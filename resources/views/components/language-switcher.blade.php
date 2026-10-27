@if ($template)
    @include($template, ['languages' => $languages, 'current' => $current, 'display' => $display] + $with)
@elseif ($variant === 'list')
    <nav {{ $attributes->merge(['class' => trim('webms-language-switcher webms-language-switcher--list '.$wrapperClass)]) }} aria-label="{{ __('webms::labels.language') }}">
        <ul class="webms-language-switcher__list">
            @foreach ($items() as $language)
                @include('webms::components.language-switcher-label', ['language' => $language, 'display' => $display, 'asLink' => true])
            @endforeach
        </ul>
    </nav>
@else
    <details {{ $attributes->merge(['class' => trim('webms-language-switcher webms-language-switcher--dropdown '.$wrapperClass)]) }}>
        <summary
            class="webms-language-switcher__current"
            aria-label="{{ __('webms::labels.language') }}: {{ $current['name'] ?? '' }}"
        >
            @if ($trigger === 'globe' || $current === null)
                <span class="{{ $globeIcon }}" aria-hidden="true"></span>
            @else
                @include('webms::components.language-switcher-label', ['language' => $current, 'display' => $display, 'asLink' => false])
            @endif
        </summary>
        <ul class="webms-language-switcher__list">
            @foreach ($items() as $language)
                @include('webms::components.language-switcher-label', ['language' => $language, 'display' => $display, 'asLink' => true])
            @endforeach
        </ul>
    </details>
@endif
