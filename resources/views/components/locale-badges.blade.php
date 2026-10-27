<span
    class="ml-1 inline-flex gap-1 align-middle"
    data-locale-badges
>
    @foreach ($locales as $locale)
        <x-webms::ui.badge size="sm">{{ strtoupper($locale) }}</x-webms::ui.badge>
    @endforeach
</span>
