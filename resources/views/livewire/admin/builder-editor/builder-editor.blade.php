{{-- pageName (read by the breadcrumbs partial) is cmsBuilderEditor's argument. --}}
<div
    x-data="cmsBuilderEditor({{ json_encode($this->page->title) }})"
    @webms-builder-refresh-canvas.window="refreshCanvas"
    data-remove-title="{{ __('webms::builder.remove_confirm_title') }}"
    data-remove-message="{{ __('webms::builder.remove_confirm_message') }}"
    data-remove-confirm="{{ __('webms::builder.remove') }}"
    data-remove-cancel="{{ __('webms::labels.cancel') }}"
>
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="mb-4 flex flex-wrap items-center gap-3">
        <div class="w-full sm:w-64">
            <flux:select
                aria-label="{{ __('webms::builder.template') }}"
                wire:model.live="template"
            >
                @foreach ($this->templateOptions as $key => $label)
                    <flux:select.option value="{{ $key }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <flux:button.group>
            <flux:button
                icon="computer-desktop"
                data-device="desktop"
                aria-label="{{ __('webms::builder.device_desktop') }}"
                x-bind:class="isDevice('desktop') ? 'bg-zinc-100 dark:bg-zinc-700' : ''"
                @click="setDevice"
                tooltip="{{ __('webms::builder.device_desktop') }}" />
            <flux:button
                icon="device-tablet"
                data-device="tablet"
                aria-label="{{ __('webms::builder.device_tablet') }}"
                x-bind:class="isDevice('tablet') ? 'bg-zinc-100 dark:bg-zinc-700' : ''"
                @click="setDevice"
                tooltip="{{ __('webms::builder.device_tablet') }}" />
            <flux:button
                icon="device-phone-mobile"
                data-device="mobile"
                aria-label="{{ __('webms::builder.device_mobile') }}"
                x-bind:class="isDevice('mobile') ? 'bg-zinc-100 dark:bg-zinc-700' : ''"
                @click="setDevice"
                tooltip="{{ __('webms::builder.device_mobile') }}" />
        </flux:button.group>
        <flux:tooltip :content="__('webms::builder.reload_canvas')">
            <flux:button
                icon="arrow-path"
                aria-label="{{ __('webms::builder.reload_canvas') }}"
                @click="reloadCanvas"
            />
        </flux:tooltip>

        <x-webms::status-badge :color="$this->page->status === 'published' ? 'success' : 'gray'">
            {{ __('webms::builder.status_'.$this->page->status) }}
        </x-webms::status-badge>
        @if ($this->page->status === 'published' && $this->page->hasUnpublishedChanges())
            <x-webms::status-badge color="warning">{{ __('webms::builder.unpublished_changes') }}</x-webms::status-badge>
        @endif

        <div class="ms-auto flex flex-wrap gap-2">
            <flux:button
                icon="cog-6-tooth"
                :href="route('webms.admin.builder.form', ['id' => $builderPageId])"
            >{{ __('webms::builder.settings_title') }}</flux:button>
            <flux:button
                icon="eye"
                :href="route('webms.admin.builder.canvas', ['id' => $builderPageId, 'preview' => 1])"
                target="_blank"
                rel="noopener"
            >{{ __('webms::builder.preview') }}</flux:button>
            @webmsCan('webms.builder.publish.update')
                @php
                    $live = $this->page->status === 'published';
                    $idle = $live && ! $this->page->hasUnpublishedChanges();
                    $empty = ! $this->page->hasWidgets($this->page->layout_draft);
                @endphp
                @if ($idle)
                    <flux:button variant="primary" icon="rocket-launch" disabled data-publish-idle>{{ __('webms::builder.publish') }}</flux:button>
                @elseif ($empty)
                    <flux:button variant="primary" icon="rocket-launch" wire:click="publish" wire:confirm="{{ __('webms::builder.publish_empty_confirm') }}">{{ __($live ? 'webms::builder.publish_changes' : 'webms::builder.publish') }}</flux:button>
                @else
                    <flux:button variant="primary" icon="rocket-launch" wire:click="publish">{{ __($live ? 'webms::builder.publish_changes' : 'webms::builder.publish') }}</flux:button>
                @endif
                @if ($live)
                    <flux:dropdown position="bottom" align="end">
                        <flux:button icon="ellipsis-vertical" aria-label="{{ __('webms::builder.more_actions') }}" />
                        <flux:menu>
                            <flux:menu.item icon="eye-slash" wire:click="unpublish">{{ __('webms::builder.unpublish') }}</flux:menu.item>
                        </flux:menu>
                    </flux:dropdown>
                @endif
            @endwebmsCan
        </div>
    </div>

    <div class="relative">
        <div class="absolute inset-0 z-10 flex items-center justify-center" wire:loading.flex wire:target="addWidget">
            <flux:icon.loading class="size-8" />
        </div>
    </div>

    <div
        class="flex justify-center rounded-2xl bg-zinc-100 p-3 dark:bg-zinc-900"
        wire:ignore
    >
        {{-- The device width binds on this wrapper: Alpine's CSP build refuses to evaluate any expression on an iframe. --}}
        <div
            class="transition-all"
            :class="frameClass"
        >
            <iframe
                class="h-[calc(100vh-19.5rem)] min-h-96 w-full rounded-xl border border-zinc-200 bg-white dark:border-zinc-700"
                src="{{ route('webms.admin.builder.canvas', ['id' => $builderPageId]) }}"
                title="{{ __('webms::builder.canvas_title') }}"
                x-ref="canvas"
            ></iframe>
        </div>
    </div>

    {{-- Widget picker --}}
    <flux:modal name="builder-widget-picker" class="md:w-[42rem]">
        <flux:heading class="mb-4" size="lg">{{ __('webms::builder.pick_widget') }}</flux:heading>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            @foreach ($this->widgets as $type => $widget)
                <flux:modal.close>
                    <flux:button
                        class="h-auto flex-col justify-center py-4"
                        :icon="$widget['icon']"
                        wire:click="addWidget('{{ $type }}')"
                    >{{ __($widget['label']) }}</flux:button>
                </flux:modal.close>
            @endforeach
        </div>
    </flux:modal>

    {{-- Settings flyout: widget props + classes, or region classes. Opened from PHP via Flux::modal('builder-settings')->show(). --}}
    <flux:modal name="builder-settings" flyout class="md:w-96">
        <flux:heading class="mb-4" size="lg">{{ $selectedRegion ? __('webms::builder.region_style') : __('webms::builder.widget_settings') }}</flux:heading>

        <div
            class="flex flex-col gap-4 pb-20"
            wire:key="builder-drawer-{{ $selectedWidgetId ?? ($selectedRegion ?? 'none') }}"
        >
            @if ($this->selectedWidgetDefinition)
                <flux:field>
                    <flux:label for="builder-widget-heading">{{ __('webms::builder.widget_heading') }}</flux:label>
                    <flux:input
                        id="builder-widget-heading"
                        type="text"
                        maxlength="120"
                        wire:model="widgetHeading"
                    />
                </flux:field>
                <flux:checkbox
                    wire:model="widgetShowHeading"
                    label="{{ __('webms::builder.widget_show_heading') }}"
                />
                @foreach ($this->selectedWidgetDefinition['props'] as $key => $schema)
                    @if ($schema['type'] === 'bool')
                        <flux:checkbox
                            wire:model="widgetProps.{{ $key }}"
                            label="{{ __($schema['label']) }}"
                        />
                    @else
                        <flux:field>
                            <flux:label for="prop-{{ $key }}">{{ __($schema['label']) }}@if ($schema['required'] ?? false) <span class="ms-1 text-red-500" aria-hidden="true">*</span>@endif</flux:label>
                            @if ($schema['type'] === 'int')
                                <flux:input
                                    id="prop-{{ $key }}"
                                    type="number"
                                    min="0"
                                    wire:model="widgetProps.{{ $key }}"
                                />
                            @elseif ($schema['type'] === 'select')
                                <flux:select
                                    id="prop-{{ $key }}"
                                    wire:model="widgetProps.{{ $key }}"
                                >
                                    @foreach ($schema['options'] as $value => $label)
                                        <flux:select.option value="{{ $value }}">{{ __($label) }}</flux:select.option>
                                    @endforeach
                                </flux:select>
                            @elseif ($schema['type'] === 'source' && ($schema['multiple'] ?? false))
                                <x-ui::adv-select
                                    wire:model="widgetProps.{{ $key }}"
                                    multiple
                                    :options="$this->pickerOptions($schema['source'])"
                                    :placeholder="__('webms::builder.none')"
                                />
                            @elseif ($key === 'section' && isset($this->selectedWidgetDefinition['props']['category']))
                                <x-ui::adv-select
                                    wire:model.live="widgetProps.{{ $key }}"
                                    :options="$this->pickerOptions($schema['source'])"
                                    :placeholder="__('webms::builder.none')"
                                />
                            @elseif ($schema['type'] === 'source')
                                {{-- adv-select ignores re-renders, so a new section needs a new element. --}}
                                <x-ui::adv-select
                                    wire:key="prop-{{ $key }}-{{ $key === 'category' ? ($widgetProps['section'] ?? '') : '' }}"
                                    wire:model="widgetProps.{{ $key }}"
                                    :options="$this->pickerOptions($schema['source'])"
                                    :placeholder="__('webms::builder.none')"
                                />
                            @else
                                <flux:input
                                    id="prop-{{ $key }}"
                                    type="text"
                                    wire:model="widgetProps.{{ $key }}"
                                />
                            @endif
                            <flux:error name="widgetProps.{{ $key }}" />
                        </flux:field>
                    @endif
                @endforeach
            @endif

            @if ($selectedWidgetId || $selectedRegion)
                <fieldset>
                    <legend class="mb-2 text-sm font-medium">{{ __('webms::builder.classes') }}</legend>
                    @foreach ($this->paletteGroupsForSelection as $group)
                        <details
                            class="group/palette border-b border-zinc-100 py-2 dark:border-zinc-800"
                            @if ($group['selected'] > 0) open @endif
                        >
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium text-zinc-600 dark:text-zinc-400">
                                <span>{{ __($group['label']) }}@if ($group['selected'] > 0)
                                        · {{ $group['selected'] }}
                                    @endif
                                </span>
                                <flux:icon.chevron-down class="size-4 transition-transform group-open/palette:rotate-180" />
                            </summary>
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach ($group['classes'] as $class)
                                    <label
                                        class="has-checked:border-zinc-900 has-checked:bg-zinc-100 dark:has-checked:border-white dark:has-checked:bg-zinc-700 cursor-pointer rounded-md border border-zinc-200 px-2 py-1 text-xs dark:border-zinc-700"
                                    >
                                        <input
                                            class="sr-only"
                                            type="checkbox"
                                            value="{{ $class }}"
                                            wire:model="{{ $selectedRegion ? 'regionClasses' : 'widgetClasses' }}"
                                        />
                                        {{ $class }}
                                    </label>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </fieldset>

                @webmsDev
                <flux:field>
                    <flux:label for="builder-custom-class">{{ __('webms::builder.custom_class') }}</flux:label>
                    <flux:input
                        id="builder-custom-class"
                        type="text"
                        placeholder="hero-banner"
                        wire:model="{{ $selectedRegion ? 'regionCustomClass' : 'widgetCustomClass' }}"
                    />
                    <flux:description>{{ __('webms::builder.custom_class_help') }}</flux:description>
                </flux:field>
                @endwebmsDev
            @endif
        </div>

        @if ($selectedWidgetId || $selectedRegion)
            <div class="sticky -bottom-6 -mx-6 -mb-6 mt-4 flex justify-end gap-2 border-t border-zinc-200 bg-white px-6 py-4 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('webms::labels.cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button
                    variant="primary"
                    wire:click="{{ $selectedRegion ? 'saveRegion' : 'saveWidget' }}"
                >{{ __('webms::builder.apply') }}</flux:button>
            </div>
        @endif
    </flux:modal>
</div>
