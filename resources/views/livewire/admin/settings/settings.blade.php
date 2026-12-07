<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <form class="space-y-6" wire:submit.prevent="save">
        <x-webms::card :title="__('webms::labels.analytics_tracking_section')">
            <div class="space-y-4">
                <flux:text size="sm">{{ __('webms::labels.analytics_tracking_intro') }}</flux:text>
                <flux:field>
                    <flux:label for="measurementId">{{ __('webms::labels.analytics_measurement_id') }}</flux:label>
                    <flux:input id="measurementId" type="text" placeholder="G-XXXXXXXXXX" wire:model="measurementId" />
                    <flux:description>{{ __('webms::labels.analytics_measurement_id_help') }}</flux:description>
                    <flux:error name="measurementId" />
                </flux:field>
                <flux:field>
                    <flux:label for="gscVerification">{{ __('webms::labels.analytics_gsc_verification') }}</flux:label>
                    <flux:input id="gscVerification" type="text" wire:model="gscVerification" />
                    <flux:description>{{ __('webms::labels.analytics_gsc_verification_help') }}</flux:description>
                    <flux:error name="gscVerification" />
                </flux:field>
                <flux:switch wire:model="requireConsent" :label="__('webms::labels.analytics_require_consent')" :description="__('webms::labels.analytics_require_consent_help')" />
            </div>
        </x-webms::card>

        <x-webms::card :title="__('webms::labels.analytics_api_section')">
            <div class="space-y-4">
                <flux:text size="sm">{{ __('webms::labels.analytics_api_intro') }}</flux:text>
                <flux:field>
                    <flux:label for="propertyId">{{ __('webms::labels.analytics_property_id') }}</flux:label>
                    <flux:input id="propertyId" type="text" inputmode="numeric" wire:model="propertyId" />
                    <flux:description>{{ __('webms::labels.analytics_property_id_help') }}</flux:description>
                    <flux:error name="propertyId" />
                </flux:field>
                <flux:field>
                    <flux:label for="gscSite">{{ __('webms::labels.analytics_gsc_site') }}</flux:label>
                    <flux:input id="gscSite" type="text" placeholder="https://example.com/ | sc-domain:example.com" wire:model="gscSite" />
                    <flux:description>{{ __('webms::labels.analytics_gsc_site_help') }}</flux:description>
                    <flux:error name="gscSite" />
                </flux:field>
                <flux:field>
                    <flux:label for="serviceAccountJson">{{ __('webms::labels.analytics_service_account') }}</flux:label>
                    @if ($this->serviceAccountEmail !== null)
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <span class="flex items-center gap-2 text-sm">
                                <flux:icon.check-circle class="size-5 text-green-600" />
                                {{ __('webms::labels.analytics_key_configured', ['email' => $this->serviceAccountEmail]) }}
                            </span>
                            @webmsCan('webms.settings.update')
                                <x-ui::confirm-button
                                    method="removeServiceAccount"
                                    labelled
                                    color="red"
                                    icon="key"
                                    :label="__('webms::labels.analytics_key_remove')"
                                    :title="__('webms::labels.analytics_key_remove')"
                                    :message="__('webms::labels.analytics_key_remove_confirm')"
                                    :confirm-text="__('webms::labels.analytics_key_remove')"
                                />
                            @endwebmsCan
                        </div>
                    @endif
                    <flux:textarea
                        class="font-mono text-xs"
                        id="serviceAccountJson"
                        rows="4"
                        autocomplete="off"
                        spellcheck="false"
                        :placeholder="$this->serviceAccountEmail === null ? '{ &quot;type&quot;: &quot;service_account&quot;, … }' : __('webms::labels.analytics_key_replace_placeholder')"
                        wire:model="serviceAccountJson"
                    />
                    <flux:description>{{ __('webms::labels.analytics_service_account_help') }}</flux:description>
                    <flux:error name="serviceAccountJson" />
                </flux:field>
            </div>
        </x-webms::card>

        @webmsCan('webms.settings.update')
            <div class="flex justify-end">
                <flux:button type="submit" variant="primary" icon="check" wire:loading.attr="disabled">
                    {{ __('webms::labels.save') }}
                </flux:button>
            </div>
        @endwebmsCan
    </form>
</div>
