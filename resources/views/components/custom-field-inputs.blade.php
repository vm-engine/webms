<flux:card>
    <flux:heading
        class="mb-4"
        size="lg"
    >{{ __('webms::labels.custom_fields') }}</flux:heading>

    <div
        class="space-y-4"
        x-data="cmsLocaleTabs('{{ $primary }}')"
    >
        @if (count($locales) > 1)
            <div
                class="flex flex-wrap gap-1 border-b border-zinc-200 dark:border-white/10"
                role="tablist"
            >
                @foreach ($locales as $locale)
                    <button
                        class="-mb-px flex items-center gap-1.5 border-b-2 px-3 py-2 text-sm font-medium transition-colors"
                        type="button"
                        role="tab"
                        :class="is('{{ $locale }}') ? 'border-zinc-800 dark:border-white' : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white'"
                        :aria-selected="is('{{ $locale }}') ? 'true' : 'false'"
                        @click="select('{{ $locale }}')"
                    >
                        {{ strtoupper($locale) }}
                        @if ($locale === $primary)
                            <span class="text-xs text-zinc-400">({{ __('webms::labels.default_language') }})</span>
                        @endif
                    </button>
                @endforeach
            </div>
        @endif

        @foreach ($locales as $locale)
            <div
                class="space-y-4"
                x-show="is('{{ $locale }}')"
                @if ($locale !== $primary) style="display: none" @endif
            >
                @foreach ($schema as $definition)
                    <div wire:key="cf-{{ $locale }}-{{ $definition['name'] }}">
                        @if ($type($definition) === 'checkbox')
                            <flux:field variant="inline">
                                <flux:checkbox
                                    id="{{ $inputId($locale, $definition) }}"
                                    wire:model="{{ $path($locale, $definition) }}"
                                />
                                <flux:label for="{{ $inputId($locale, $definition) }}">{{ $label($definition) }}</flux:label>
                            </flux:field>
                        @else
                            <flux:field>
                                <flux:label for="{{ $inputId($locale, $definition) }}">
                                    {{ $label($definition) }}
                                    @if ($isRequired($definition, $locale))
                                        <span class="text-red-500">*</span>
                                    @endif
                                </flux:label>

                                @switch ($type($definition))
                                    @case('textarea')
                                        <flux:textarea
                                            id="{{ $inputId($locale, $definition) }}"
                                            rows="3"
                                            wire:model="{{ $path($locale, $definition) }}"
                                        />
                                    @break

                                    @case('select')
                                        <flux:select
                                            id="{{ $inputId($locale, $definition) }}"
                                            wire:model="{{ $path($locale, $definition) }}"
                                        >
                                            <flux:select.option value="">—</flux:select.option>
                                            @foreach ($options($definition) as $option)
                                                <flux:select.option value="{{ $option['value'] }}">{{ $option['label'] }}</flux:select.option>
                                            @endforeach
                                        </flux:select>
                                    @break

                                    @case('radio')
                                        <flux:radio.group
                                            class="flex flex-wrap gap-4"
                                            wire:model="{{ $path($locale, $definition) }}"
                                        >
                                            @foreach ($options($definition) as $option)
                                                <flux:radio
                                                    value="{{ $option['value'] }}"
                                                    label="{{ $option['label'] }}"
                                                />
                                            @endforeach
                                        </flux:radio.group>
                                    @break

                                    @case('date')
                                    @case('datetime')
                                        <x-ui::datepicker
                                            id="{{ $inputId($locale, $definition) }}"
                                            wire:model="{{ $path($locale, $definition) }}"
                                            :options="$datepickerConfig($definition)"
                                        />
                                    @break

                                    @case('checkboxes')
                                        <flux:checkbox.group
                                            class="flex flex-wrap gap-4"
                                            wire:model="{{ $path($locale, $definition) }}"
                                        >
                                            @foreach ($options($definition) as $option)
                                                <flux:checkbox
                                                    value="{{ $option['value'] }}"
                                                    label="{{ $option['label'] }}"
                                                />
                                            @endforeach
                                        </flux:checkbox.group>
                                    @break

                                    @default
                                        <flux:input
                                            id="{{ $inputId($locale, $definition) }}"
                                            type="{{ $htmlInputType($definition) }}"
                                            @if ($type($definition) === 'number') step="any" @endif
                                            wire:model="{{ $path($locale, $definition) }}"
                                        />
                                @endswitch

                                <flux:error name="{{ $path($locale, $definition) }}" />
                                @if ($help($definition) !== '')
                                    <flux:description>{{ $help($definition) }}</flux:description>
                                @endif
                                @if ($locale !== $primary)
                                    <flux:description>{{ __('webms::labels.translation_fallback_hint') }}</flux:description>
                                @endif
                            </flux:field>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</flux:card>
