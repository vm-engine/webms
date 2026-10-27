@if ($items->isNotEmpty())
    @if ($template)
        @include($template, ['items' => $items, 'position' => $position] + $with)
    @else
        <nav
            class="webms-menu webms-menu--{{ $position }}"
            aria-label="{{ $position }} navigation"
        >
            <ul class="webms-menu__list">
                @foreach ($items as $item)
                    <li class="webms-menu__item {{ $item->children->isNotEmpty() ? 'webms-menu__item--has-children' : '' }}">
                        <a
                            class="webms-menu__link"
                            href="{{ $item->resolveUrl() }}"
                            @if ($item->open_new_tab) target="_blank"
                                rel="noopener noreferrer" @endif
                        >{{ $item->translate('label') }}</a>

                        @if ($item->children->isNotEmpty())
                            <ul class="webms-menu__submenu">
                                @foreach ($item->children as $child)
                                    <li
                                        class="webms-menu__subitem {{ $child->children->isNotEmpty() ? 'webms-menu__subitem--has-children' : '' }}">
                                        <a
                                            class="webms-menu__sublink"
                                            href="{{ $child->resolveUrl() }}"
                                            @if ($child->open_new_tab) target="_blank"
                                                rel="noopener noreferrer" @endif
                                        >{{ $child->translate('label') }}</a>

                                        @if ($child->children->isNotEmpty())
                                            <ul class="webms-menu__submenu webms-menu__submenu--level-2">
                                                @foreach ($child->children as $grandchild)
                                                    <li class="webms-menu__subitem webms-menu__subitem--level-2">
                                                        <a
                                                            class="webms-menu__sublink webms-menu__sublink--level-2"
                                                            href="{{ $grandchild->resolveUrl() }}"
                                                            @if ($grandchild->open_new_tab) target="_blank"
                                                                rel="noopener noreferrer" @endif
                                                        >{{ $grandchild->translate('label') }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
@endif
