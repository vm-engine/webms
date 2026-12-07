<div>
@if ($canManageSchema || $allowAdd || $value !== [])
<x-webms::card class="mt-6" :title="__('webms::labels.custom_vars')" collapsible :collapsed="empty($value)">
<div class="space-y-4">
    <div>
        <div class="flex flex-col items-start gap-3">
            @if ($canManageSchema)
                <flux:checkbox
                    wire:model.live="allowAdd"
                    label="{{ __('webms::labels.custom_var_allow_add') }}"
                />
            @endif
            @if ($canManageSchema || $allowAdd)
                <flux:button
                    size="sm"
                    variant="primary"
                    icon="plus"
                    wire:click="addVar"
                >{{ __('webms::labels.add_var') }}</flux:button>
            @endif
        </div>
    </div>

    @if (empty($value))
        <flux:text size="sm">{{ __('webms::labels.no_custom_vars') }}</flux:text>
    @elseif ($canManageSchema)
        {{-- Schema manager view: full editable table --}}
        <flux:table>
            <flux:table.columns>
                <flux:table.column class="w-36">{{ __('webms::labels.var_key') }}</flux:table.column>
                <flux:table.column class="w-40">{{ __('webms::labels.var_label') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.var_value') }}</flux:table.column>
                <flux:table.column
                    class="w-24"
                    align="center"
                >{{ __('webms::labels.var_editable') }}</flux:table.column>
                <flux:table.column class="w-10"></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($value as $index => $var)
                    <flux:table.row :key="'var-'.$index">
                        <flux:table.cell>
                            <flux:input
                                class="font-mono"
                                size="sm"
                                type="text"
                                placeholder="key_name"
                                wire:model.live="value.{{ $index }}.key"
                            />
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:input
                                size="sm"
                                type="text"
                                placeholder="{{ __('webms::labels.var_label_placeholder') }}"
                                wire:model.live="value.{{ $index }}.label"
                            />
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:input
                                size="sm"
                                type="text"
                                wire:model.live="value.{{ $index }}.value"
                            />
                        </flux:table.cell>
                        <flux:table.cell align="center">
                            <flux:checkbox
                                title="{{ __('webms::labels.var_editable_hint') }}"
                                aria-label="{{ __('webms::labels.var_editable') }}"
                                wire:model.live="value.{{ $index }}.editable"
                            />
                        </flux:table.cell>
                        <flux:table.cell align="end">
                            <flux:button
                                size="sm"
                                variant="ghost"
                                square
                                icon="trash"
                                aria-label="{{ __('webms::labels.remove_var') }}"
                                wire:click="removeVar({{ $index }})"
                                tooltip="{{ __('webms::labels.remove_var') }}" />
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @else
        {{-- Non-schema user view: only editable values --}}
        <div class="space-y-4">
            @foreach ($value as $index => $var)
                <div wire:key="var-{{ $index }}">
                    @if (empty($var['key']))
                        <div class="flex items-end gap-2">
                            <flux:field class="flex-1">
                                <flux:label>{{ __('webms::labels.var_key') }} <span class="text-red-500">*</span></flux:label>
                                <flux:input
                                    class="font-mono"
                                    type="text"
                                    placeholder="key_name"
                                    wire:model.live="value.{{ $index }}.key"
                                />
                            </flux:field>
                            <flux:field class="flex-1">
                                <flux:label>{{ __('webms::labels.var_value') }}</flux:label>
                                <flux:input
                                    type="text"
                                    wire:model.live="value.{{ $index }}.value"
                                />
                            </flux:field>
                            <flux:button
                                variant="danger"
                                square
                                icon="trash"
                                aria-label="{{ __('webms::labels.remove_var') }}"
                                wire:click="removeVar({{ $index }})"
                                tooltip="{{ __('webms::labels.remove_var') }}" />
                        </div>
                    @elseif ($var['editable'] ?? true)
                        <flux:field>
                            <flux:label>{{ ($var['label'] ?? '') ?: $var['key'] }}</flux:label>
                            <flux:input
                                type="text"
                                wire:model.live="value.{{ $index }}.value"
                            />
                        </flux:field>
                    @else
                        <flux:field>
                            <flux:label>{{ ($var['label'] ?? '') ?: $var['key'] }}</flux:label>
                            <flux:input
                                icon="lock-closed"
                                readonly
                                disabled
                                :value="$var['value']"
                            />
                        </flux:field>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
</x-webms::card>
@endif
</div>
