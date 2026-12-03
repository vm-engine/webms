<span
    class="ml-1 inline-flex gap-1 align-middle"
    data-locale-badges
>
    @foreach ($locales as $locale)
        <flux:badge size="sm">{{ strtoupper($locale) }}</flux:badge>
    @endforeach
</span>
