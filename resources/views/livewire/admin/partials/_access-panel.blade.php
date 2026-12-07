{{--
    Access panel: visibility + view/manage lists for a form object using HasAccessFields.
    Params: $withInherit (bool), $withManagers (bool), $inheritedValue (?string label of the inherited visibility).
    The host component must `use WithAccessPicker` (searchPrincipals / loadPrincipals).
--}}
<x-webms::card :title="__('webms::access.panel')" collapsible collapsed>
    <div class="grid gap-4">
        @unless ($this->form->canEditAccess)
            <flux:callout
                variant="secondary"
                icon="information-circle"
            >
                <flux:callout.text>{{ __('webms::access.read_only') }}</flux:callout.text>
            </flux:callout>
        @endunless

        <flux:field>
            <flux:label for="visibility">{{ __('webms::access.visibility') }} <span class="text-red-500">*</span></flux:label>
            <x-ui::adv-select
                wire:model.live="form.visibility"
                :disabled="! $this->form->canEditAccess"
                :options="$this->form->visibilityOptions($withInherit)"
            />
            @if ($withInherit && $this->form->visibility === 'inherit' && $inheritedValue)
                <flux:description>{{ __('webms::access.inherited_value', ['value' => $inheritedValue]) }}</flux:description>
            @endif
            <flux:error name="form.visibility" />
        </flux:field>

        @foreach ($withManagers ? ['view', 'manage'] : ['view'] as $list)
            <flux:field :key="'access-'.$list">
                <flux:label>{{ __($list === 'view' ? 'webms::access.viewers' : 'webms::access.managers') }}</flux:label>
                @if (count($this->form->lockedPrincipals[$list]))
                    <div class="mb-2 flex flex-wrap gap-2">
                        @foreach ($this->form->lockedPrincipals[$list] as $locked)
                            <flux:badge
                                size="sm"
                                icon="lock-closed"
                                :color="$locked['reason'] === 'locked' ? 'amber' : 'zinc'"
                                title="{{ __('webms::access.'.$locked['reason']) }}"
                            >
                                {{ $locked['label'] }}
                                <span class="sr-only">({{ __('webms::access.'.$locked['reason']) }})</span>
                            </flux:badge>
                        @endforeach
                    </div>
                @endif
                <x-ui::adv-select
                    wire:model="form.{{ $list === 'view' ? 'viewPrincipals' : 'managePrincipals' }}"
                    multiple
                    :disabled="! $this->form->canEditAccess"
                    search-method="searchPrincipals"
                    load-method="loadPrincipals"
                    placeholder="{{ __('webms::access.principals_placeholder') }}"
                />
                <flux:description>{{ __($list === 'view' ? 'webms::access.viewers_help' : 'webms::access.managers_help') }}</flux:description>
                <flux:error name="form.{{ $list === 'view' ? 'viewPrincipals' : 'managePrincipals' }}" />
            </flux:field>
        @endforeach
    </div>
</x-webms::card>
