<div
    class="webms-tabs mb-4"
    role="tablist"
>
    @foreach ($locales as $locale)
        <button
            class="webms-tab {{ $hasError($locale) ? 'text-red-600 dark:text-red-400' : '' }}"
            type="button"
            role="tab"
            :class="is('{{ $locale }}') ? 'webms-tab-active' : ''"
            :aria-selected="is('{{ $locale }}') ? 'true' : 'false'"
            @click="select('{{ $locale }}')"
        >
            {{ strtoupper($locale) }}
            @if ($locale === $primary)
                <span class="text-xs text-gray-400">({{ __('webms::labels.default_language') }})</span>
            @else
                <span
                    class="text-xs"
                    title="{{ $isFilled($locale) ? __('webms::labels.translated') : __('webms::labels.not_translated') }}"
                >{{ $isFilled($locale) ? '●' : '○' }}</span>
            @endif
            @if ($hasError($locale))
                <span class="ph ph-warning-circle"></span>
            @endif
        </button>
    @endforeach
</div>
