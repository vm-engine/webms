<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::ui.confirm-dialog />

    <form
        class="space-y-6"
        wire:submit.prevent="save"
    >
        <x-webms::ui.panel :title="__('webms::labels.analytics_tracking_section')">
            <div class="webms-panel-body space-y-4 p-5 sm:p-6">
                <div>
                    <label
                        class="form-label"
                        for="measurementId"
                    >{{ __('webms::labels.analytics_measurement_id') }}</label>
                    <input
                        class="form-input @error('measurementId') has-error @enderror"
                        id="measurementId"
                        type="text"
                        placeholder="G-XXXXXXXXXX"
                        wire:model="measurementId"
                    >
                    <p class="form-help">{{ __('webms::labels.analytics_measurement_id_help') }}</p>
                    @error('measurementId')
                        <p class="form-error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label
                        class="form-label"
                        for="gscVerification"
                    >{{ __('webms::labels.analytics_gsc_verification') }}</label>
                    <input
                        class="form-input @error('gscVerification') has-error @enderror"
                        id="gscVerification"
                        type="text"
                        wire:model="gscVerification"
                    >
                    <p class="form-help">{{ __('webms::labels.analytics_gsc_verification_help') }}</p>
                    @error('gscVerification')
                        <p class="form-error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-start gap-3">
                    <x-webms::ui.toggler
                        id="requireConsent"
                        wire:model="requireConsent"
                        :inline="true"
                        :checked="$requireConsent"
                        activeColor="green"
                    />
                    <div>
                        <span class="text-sm">{{ __('webms::labels.analytics_require_consent') }}</span>
                        <p class="form-help">{{ __('webms::labels.analytics_require_consent_help') }}</p>
                    </div>
                </div>
            </div>
        </x-webms::ui.panel>

        <x-webms::ui.panel :title="__('webms::labels.analytics_api_section')">
            <div class="webms-panel-body space-y-4 p-5 sm:p-6">
                <div>
                    <label
                        class="form-label"
                        for="propertyId"
                    >{{ __('webms::labels.analytics_property_id') }}</label>
                    <input
                        class="form-input @error('propertyId') has-error @enderror"
                        id="propertyId"
                        type="text"
                        inputmode="numeric"
                        wire:model="propertyId"
                    >
                    <p class="form-help">{{ __('webms::labels.analytics_property_id_help') }}</p>
                    @error('propertyId')
                        <p class="form-error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label
                        class="form-label"
                        for="gscSite"
                    >{{ __('webms::labels.analytics_gsc_site') }}</label>
                    <input
                        class="form-input @error('gscSite') has-error @enderror"
                        id="gscSite"
                        type="text"
                        placeholder="https://example.com/ | sc-domain:example.com"
                        wire:model="gscSite"
                    >
                    <p class="form-help">{{ __('webms::labels.analytics_gsc_site_help') }}</p>
                    @error('gscSite')
                        <p class="form-error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label
                        class="form-label"
                        for="serviceAccountJson"
                    >{{ __('webms::labels.analytics_service_account') }}</label>
                    @if ($this->serviceAccountEmail !== null)
                        <div class="webms-status-row mb-2">
                            <span class="text-sm">
                                <span class="ph ph-check-circle text-green-600"></span>
                                {{ __('webms::labels.analytics_key_configured', ['email' => $this->serviceAccountEmail]) }}
                            </span>
                            @webmsCan('webms.settings.update')
                            <button
                                class="btn xs danger"
                                type="button"
                                @click="$dispatch('webms-confirm', {
                                    title: '{{ __('webms::labels.analytics_key_remove') }}',
                                    message: '{{ __('webms::labels.analytics_key_remove_confirm') }}',
                                    confirmText: '{{ __('webms::labels.analytics_key_remove') }}',
                                    confirmColor: 'danger',
                                    icon: 'ph ph-key',
                                    wireMethod: 'removeServiceAccount',
                                    wireComponent: '{{ $this->getId() }}'
                                })"
                            >{{ __('webms::labels.analytics_key_remove') }}</button>
                            @endwebmsCan
                        </div>
                    @endif
                    <textarea
                        class="form-input font-mono text-xs @error('serviceAccountJson') has-error @enderror"
                        id="serviceAccountJson"
                        rows="4"
                        autocomplete="off"
                        spellcheck="false"
                        placeholder="{{ $this->serviceAccountEmail === null ? '{ "type": "service_account", … }' : __('webms::labels.analytics_key_replace_placeholder') }}"
                        wire:model="serviceAccountJson"
                    ></textarea>
                    <p class="form-help">{{ __('webms::labels.analytics_service_account_help') }}</p>
                    @error('serviceAccountJson')
                        <p class="form-error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </x-webms::ui.panel>

        @webmsCan('webms.settings.update')
        <div class="flex justify-end">
            <button
                class="btn primary"
                type="submit"
                wire:loading.attr="disabled"
            >
                <span
                    class="ph ph-floppy-disk"
                    wire:loading.remove
                ></span>
                <span
                    class="ph ph-circle-notch webms-spin"
                    wire:loading
                ></span>
                {{ __('webms::labels.save') }}
            </button>
        </div>
        @endwebmsCan
    </form>
</div>
