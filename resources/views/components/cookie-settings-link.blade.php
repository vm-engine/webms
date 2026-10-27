<button
    {{ $attributes->merge(['class' => 'webms-consent-link', 'type' => 'button']) }}
    x-data
    x-on:click="$dispatch('webms-consent-open')"
>{{ __('webms::labels.consent_settings') }}</button>
