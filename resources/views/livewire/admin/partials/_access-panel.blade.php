{{--
    Access panel: visibility + view/manage lists for a form object using HasAccessFields.
    Params: $withInherit (bool), $withManagers (bool), $inheritedValue (?string label of the inherited visibility).
    The host component must `use WithAccessPicker` (searchPrincipals / loadPrincipals).
--}}
<x-webms::ui.panel :title="__('webms::access.panel')">
    <div class="webms-panel-body p-5 sm:p-6 grid gap-4">
        @unless ($this->form->canEditAccess)
            <x-webms::ui.alert
                type="info"
                :dismissible="false"
                :message="__('webms::access.read_only')"
            />
        @endunless

        <div>
            <label
                class="form-label required"
                for="visibility"
            >{{ __('webms::access.visibility') }}</label>
            <x-webms::ui.adv-select
                wire-model="form.visibility"
                :live="true"
                :disabled="!$this->form->canEditAccess"
                :options="$this->form->visibilityOptions($withInherit)"
            />
            @if ($withInherit && $this->form->visibility === 'inherit' && $inheritedValue)
                <p class="form-help">{{ __('webms::access.inherited_value', ['value' => $inheritedValue]) }}</p>
            @endif
            @error('form.visibility')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        @foreach ($withManagers ? ['view', 'manage'] : ['view'] as $list)
            <div wire:key="access-{{ $list }}">
                <label
                    class="form-label">{{ __($list === 'view' ? 'webms::access.viewers' : 'webms::access.managers') }}</label>
                @if (count($this->form->lockedPrincipals[$list]))
                    <div class="flex flex-wrap gap-2 mb-2">
                        @foreach ($this->form->lockedPrincipals[$list] as $locked)
                            <x-webms::ui.badge
                                :color="$locked['reason'] === 'locked' ? 'warning' : 'gray'"
                                icon="ph ph-lock"
                                title="{{ __('webms::access.' . $locked['reason']) }}"
                            >
                                {{ $locked['label'] }}
                                <span class="sr-only">({{ __('webms::access.' . $locked['reason']) }})</span>
                            </x-webms::ui.badge>
                        @endforeach
                    </div>
                @endif
                <x-webms::ui.adv-select
                    wire-model="form.{{ $list === 'view' ? 'viewPrincipals' : 'managePrincipals' }}"
                    :multiple="true"
                    :disabled="!$this->form->canEditAccess"
                    search-method="searchPrincipals"
                    load-method="loadPrincipals"
                    placeholder="{{ __('webms::access.principals_placeholder') }}"
                />
                <p class="form-help">
                    {{ __($list === 'view' ? 'webms::access.viewers_help' : 'webms::access.managers_help') }}</p>
                @error('form.' . ($list === 'view' ? 'viewPrincipals' : 'managePrincipals') . '.*')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
    </div>
</x-webms::ui.panel>
