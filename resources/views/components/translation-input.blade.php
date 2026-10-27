@foreach ($locales as $locale)
    <div
        x-show="is('{{ $locale }}')"
        style="display: none"
    >
        <label
            class="form-label"
            for="{{ $inputId($locale) }}"
        >{{ $label }} <span class="text-xs text-gray-400">({{ strtoupper($locale) }})</span></label>
        @if ($type === 'rte')
            <x-webms::rte
                :name="$fieldName($locale)"
                :value="$values[$locale][$field] ?? ''"
                :height="$height"
            />
        @elseif ($type === 'textarea')
            <textarea
                class="form-input @error($fieldName($locale)) has-error @enderror"
                id="{{ $inputId($locale) }}"
                rows="{{ $rows }}"
                placeholder="{{ $placeholder }}"
                wire:model="{{ $fieldName($locale) }}"
            ></textarea>
        @else
            <input
                class="form-input @error($fieldName($locale)) has-error @enderror"
                id="{{ $inputId($locale) }}"
                type="text"
                placeholder="{{ $placeholder }}"
                wire:model="{{ $fieldName($locale) }}"
            />
        @endif
        @error($fieldName($locale))
            <p class="form-error">{{ $message }}</p>
        @enderror
        <p class="form-help">{{ __('webms::labels.translation_fallback_hint') }}</p>
    </div>
@endforeach
