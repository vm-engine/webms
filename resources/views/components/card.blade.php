@props(['title' => null, 'collapsible' => false, 'collapsed' => false])
{{--
    Form/section card on Flux. `collapsible` folds the body under the title (`collapsed` starts it
    closed). The cmsForm helper opens a collapsed card that holds the first validation error,
    found through [data-webms-collapsible].
--}}
<flux:card
    {{ $attributes }}
    :x-data="$collapsible ? '{ open: '.($collapsed ? 'false' : 'true').' }' : null"
    :data-webms-collapsible="$collapsible ? '' : null"
>
    @if ($title)
        @if ($collapsible)
            <button
                class="-m-1 flex w-[calc(100%+0.5rem)] items-center justify-between p-1 text-start"
                type="button"
                :aria-expanded="open ? 'true' : 'false'"
                @click="open = !open"
            >
                <flux:heading size="lg">{{ $title }}</flux:heading>
                <flux:icon.chevron-down
                    class="size-4 text-zinc-400 transition-transform"
                    ::class="{ 'rotate-180': open }"
                />
            </button>
        @else
            <flux:heading size="lg">{{ $title }}</flux:heading>
        @endif
    @endif

    <div
        @class(['mt-4' => $title])
        @if ($collapsible) x-show="open" x-cloak @endif
    >{{ $slot }}</div>
</flux:card>
