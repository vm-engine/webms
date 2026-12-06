<flux:card class="mt-6 space-y-4">
    <div class="flex items-center justify-between gap-4">
        <div>
            <flux:heading size="lg">{{ __('webms::labels.custom_fields_schema') }}</flux:heading>
            <flux:text size="sm">{{ __('webms::labels.custom_fields_schema_hint') }}</flux:text>
        </div>
        <flux:button
            size="sm"
            variant="primary"
            icon="plus"
            wire:click="addField"
        >{{ __('webms::labels.add_field') }}</flux:button>
    </div>

    <div class="space-y-4">
        @forelse ($form->fieldSchema as $index => $field)
            <div
                class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700"
                wire:key="field-def-{{ $field['id'] ?? 'new-'.$index }}"
            >
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <flux:field>
                        <flux:label>{{ __('webms::labels.field_name') }} <span class="text-red-500">*</span></flux:label>
                        <flux:input
                            class="font-mono"
                            size="sm"
                            type="text"
                            placeholder="field_name"
                            wire:model.blur="form.fieldSchema.{{ $index }}.name"
                        />
                        <flux:error name="form.fieldSchema.{{ $index }}.name" />
                    </flux:field>
                    <flux:field>
                        <flux:label>{{ __('webms::labels.field_label') }} <span class="text-red-500">*</span></flux:label>
                        <flux:input
                            size="sm"
                            type="text"
                            wire:model.blur="form.fieldSchema.{{ $index }}.label"
                        />
                        <flux:error name="form.fieldSchema.{{ $index }}.label" />
                    </flux:field>
                    <flux:field>
                        <flux:label>{{ __('webms::labels.field_type') }} <span class="text-red-500">*</span></flux:label>
                        <flux:select
                            size="sm"
                            wire:model.live="form.fieldSchema.{{ $index }}.type"
                            :disabled="$this->isFieldLocked($field)"
                        >
                            @foreach ($this->fieldTypeOptions as $type)
                                <flux:select.option value="{{ $type['value'] }}">{{ $type['label'] }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        @if ($this->isFieldLocked($field))
                            <flux:description>{{ __('webms::labels.field_type_locked') }}</flux:description>
                        @endif
                        <flux:error name="form.fieldSchema.{{ $index }}.type" />
                    </flux:field>
                    <flux:field>
                        <flux:label>{{ __('webms::labels.field_default') }}</flux:label>
                        <flux:input
                            size="sm"
                            type="text"
                            wire:model.blur="form.fieldSchema.{{ $index }}.default"
                        />
                        <flux:error name="form.fieldSchema.{{ $index }}.default" />
                    </flux:field>
                    <flux:field class="sm:col-span-2">
                        <flux:label>{{ __('webms::labels.field_help') }}</flux:label>
                        <flux:input
                            size="sm"
                            type="text"
                            wire:model.blur="form.fieldSchema.{{ $index }}.help"
                        />
                        <flux:error name="form.fieldSchema.{{ $index }}.help" />
                    </flux:field>
                </div>

                @if ($this->fieldHasOptions($field))
                    <div class="mt-3">
                        <div class="mb-2 flex items-center justify-between">
                            <flux:label>{{ __('webms::labels.field_options') }}</flux:label>
                            <flux:button
                                size="xs"
                                icon="plus"
                                wire:click="addOption({{ $index }})"
                            >{{ __('webms::labels.add_option') }}</flux:button>
                        </div>
                        <flux:error name="form.fieldSchema.{{ $index }}.options" />
                        @foreach ($field['options'] ?? [] as $optionIndex => $option)
                            <div
                                class="mb-2 flex gap-2"
                                wire:key="field-{{ $index }}-opt-{{ $optionIndex }}"
                            >
                                <flux:input
                                    class="font-mono"
                                    size="sm"
                                    type="text"
                                    placeholder="{{ __('webms::labels.field_option_value') }}"
                                    wire:model.blur="form.fieldSchema.{{ $index }}.options.{{ $optionIndex }}.value"
                                />
                                <flux:input
                                    size="sm"
                                    type="text"
                                    placeholder="{{ __('webms::labels.field_option_label') }}"
                                    wire:model.blur="form.fieldSchema.{{ $index }}.options.{{ $optionIndex }}.label"
                                />
                                <flux:button
                                    size="sm"
                                    variant="ghost"
                                    square
                                    icon="trash"
                                    aria-label="{{ __('webms::labels.remove_option') }}"
                                    wire:click="removeOption({{ $index }}, {{ $optionIndex }})"
                                    tooltip="{{ __('webms::labels.remove_option') }}" />
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-3 flex flex-wrap items-center gap-4">
                    <flux:checkbox
                        wire:model="form.fieldSchema.{{ $index }}.required"
                        label="{{ __('webms::labels.field_required') }}"
                    />
                    <flux:checkbox
                        wire:model="form.fieldSchema.{{ $index }}.searchable"
                        label="{{ __('webms::labels.field_searchable') }}"
                    />
                    <flux:checkbox
                        wire:model="form.fieldSchema.{{ $index }}.filterable"
                        label="{{ __('webms::labels.field_filterable') }}"
                    />
                    @if ($this->fieldIsSortable($field))
                        <flux:checkbox
                            wire:model="form.fieldSchema.{{ $index }}.sortable"
                            label="{{ __('webms::labels.field_sortable') }}"
                        />
                    @endif
                    <div class="ms-auto flex gap-1">
                        <flux:button
                            size="sm"
                            square
                            icon="arrow-up"
                            aria-label="{{ __('webms::labels.move_up') }}"
                            tooltip="{{ __('webms::labels.move_up') }}"
                            wire:click="moveField({{ $index }}, -1)"
                        />
                        <flux:button
                            size="sm"
                            square
                            icon="arrow-down"
                            aria-label="{{ __('webms::labels.move_down') }}"
                            tooltip="{{ __('webms::labels.move_down') }}"
                            wire:click="moveField({{ $index }}, 1)"
                        />
                        <flux:button
                            size="sm"
                            variant="danger"
                            square
                            icon="trash"
                            aria-label="{{ __('webms::labels.remove_field') }}"
                            wire:click="removeField({{ $index }})"
                            tooltip="{{ __('webms::labels.remove_field') }}" />
                    </div>
                </div>
            </div>
        @empty
            <flux:text size="sm">{{ __('webms::labels.no_custom_fields') }}</flux:text>
        @endforelse
    </div>
</flux:card>
