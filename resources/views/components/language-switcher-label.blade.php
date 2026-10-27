@if ($asLink)
<li class="webms-language-switcher__item {{ $language['active'] ? 'webms-language-switcher__item--active' : '' }}">
    <a
        class="webms-language-switcher__link"
        href="{{ $language['url'] }}"
        hreflang="{{ str_replace('_', '-', $language['code']) }}"
        lang="{{ str_replace('_', '-', $language['code']) }}"
        @if ($language['active']) aria-current="true" @endif
        @if ($display === 'icon') aria-label="{{ $language['name'] }}" title="{{ $language['name'] }}" @endif
    >
@endif
@if (str_starts_with($display, 'icon') && $language['icon'] !== null)
    @if ($language['icon']['type'] === 'image')
        <img class="webms-language-switcher__icon" src="{{ $language['icon']['value'] }}" alt="" width="20" height="20" loading="lazy" />
    @elseif ($language['icon']['type'] === 'class')
        <span class="webms-language-switcher__icon {{ $language['icon']['value'] }}" aria-hidden="true"></span>
    @else
        <span class="webms-language-switcher__icon" aria-hidden="true">{{ $language['icon']['value'] }}</span>
    @endif
@endif
@if (in_array($display, ['name', 'icon-name'], true))
    <span class="webms-language-switcher__name">{{ $language['name'] }}</span>
@elseif (in_array($display, ['code', 'icon-code'], true) || ($display === 'icon' && ! (str_starts_with($display, 'icon') && $language['icon'] !== null)))
    <span class="webms-language-switcher__code">{{ strtoupper($language['code']) }}</span>
@elseif ($display === 'both')
    <span class="webms-language-switcher__code">{{ strtoupper($language['code']) }}</span>
    <span class="webms-language-switcher__separator" aria-hidden="true">·</span>
    <span class="webms-language-switcher__name">{{ $language['name'] }}</span>
@endif
@if ($asLink)
    </a>
</li>
@endif
