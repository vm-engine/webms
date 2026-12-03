@foreach ($locales as $locale)
    <div
        x-show="is('{{ $locale }}')"
        style="display: none"
    >
        @if ($type === 'rte')
            <flux:label for="{{ $inputId($locale) }}">{{ $label }} <span class="text-xs text-zinc-400">({{ strtoupper($locale) }})</span></flux:label>
            <x-webms::rte
                :name="$fieldName($locale)"
                :value="$values[$locale][$field] ?? ''"
                :height="$height"
            />
            <flux:error name="{{ $fieldName($locale) }}" />
        @else
            <flux:field>
                <flux:label for="{{ $inputId($locale) }}">{{ $label }} <span class="text-xs text-zinc-400">({{ strtoupper($locale) }})</span></flux:label>
                @if ($type === 'textarea')
                    <flux:textarea
                        id="{{ $inputId($locale) }}"
                        rows="{{ $rows }}"
                        placeholder="{{ $placeholder }}"
                        wire:model="{{ $fieldName($locale) }}"
                    />
                @else
                    <flux:input
                        id="{{ $inputId($locale) }}"
                        type="text"
                        placeholder="{{ $placeholder }}"
                        wire:model="{{ $fieldName($locale) }}"
                    />
                @endif
                <flux:error name="{{ $fieldName($locale) }}" />
                <flux:description>{{ __('webms::labels.translation_fallback_hint') }}</flux:description>
            </flux:field>
        @endif
    </div>
@endforeach
