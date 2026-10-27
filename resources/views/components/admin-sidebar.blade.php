<nav
    class="flex flex-col gap-1 p-4"
    aria-label="{{ __('webms::menu.be.parent') }}"
>
    @foreach ($items() as $item)
        <a
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' =>
                    $item['active'],
                'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5' => !$item[
                    'active'
                ],
            ])
            href="{{ $item['url'] }}"
            wire:navigate
            @if ($item['active']) aria-current="page" @endif
        >
            <i
                class="{{ $item['icon'] }} text-lg"
                aria-hidden="true"
            ></i>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
