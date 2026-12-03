<div
    class="mb-4 flex flex-wrap gap-1 border-b border-zinc-200 dark:border-white/10"
    role="tablist"
>
    @foreach ($locales as $locale)
        <button
            @class([
                '-mb-px flex items-center gap-1.5 border-b-2 px-3 py-2 text-sm font-medium transition-colors',
                'text-red-600 dark:text-red-400' => $hasError($locale),
            ])
            type="button"
            role="tab"
            :class="is('{{ $locale }}') ? 'border-zinc-800 dark:border-white' : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white'"
            :aria-selected="is('{{ $locale }}') ? 'true' : 'false'"
            @click="select('{{ $locale }}')"
        >
            {{ strtoupper($locale) }}
            @if ($locale === $primary)
                <span class="text-xs text-zinc-400">({{ __('webms::labels.default_language') }})</span>
            @else
                <span
                    class="text-xs"
                    title="{{ $isFilled($locale) ? __('webms::labels.translated') : __('webms::labels.not_translated') }}"
                >{{ $isFilled($locale) ? '●' : '○' }}</span>
            @endif
            @if ($hasError($locale))
                <flux:icon.exclamation-circle class="size-4" />
            @endif
        </button>
    @endforeach
</div>
