{{-- Placeholder renders before the component mounts: no $this here. --}}
@placeholder
    <div>
        <div class="h-64 animate-pulse rounded-xl bg-zinc-100 dark:bg-zinc-800"></div>
    </div>
@endplaceholder

<div>
    <x-webms::card :title="$this->title()">
        <div class="space-y-6">
            @if ($this->report['state'] === 'not_configured')
                <div class="flex flex-col items-center gap-3 py-8 text-center">
                    <flux:icon.puzzle-piece class="size-8 text-zinc-400" />
                    <flux:text>{{ $this->report['message'] }}</flux:text>
                    @webmsCan('webms.settings.read')
                        <flux:button :href="route('webms.admin.settings')" wire:navigate>{{ __('webms::labels.analytics_configure_link') }}</flux:button>
                    @endwebmsCan
                </div>
            @elseif ($this->report['state'] === 'error')
                <flux:callout variant="danger" icon="exclamation-circle">
                    <flux:callout.text>{{ $this->report['message'] }}</flux:callout.text>
                </flux:callout>
            @else
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($this->report['tiles'] as $tile)
                        <x-ui::stat-tile :icon="$tile['icon']" color="blue" :label="$tile['label']" :value="$tile['value']" />
                    @endforeach
                </div>

                @if ($this->report['trend'] !== '')
                    <figure>
                        <figcaption class="mb-2 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ $this->report['trend_label'] }}</figcaption>
                        <svg class="h-32 w-full text-blue-500" viewBox="0 0 600 120" preserveAspectRatio="none" role="img" aria-label="{{ $this->report['trend_label'] }}">
                            <polyline points="{{ $this->report['trend'] }}" fill="none" stroke="currentColor" stroke-width="2" vector-effect="non-scaling-stroke" />
                        </svg>
                    </figure>
                @endif

                <div class="grid gap-6 lg:grid-cols-2">
                    @foreach ($this->report['tables'] as $table)
                        <div>
                            <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ $table['title'] }}</h3>
                            @if ($table['rows'] === [])
                                <flux:text size="sm">{{ __('webms::labels.analytics_no_data') }}</flux:text>
                            @else
                                <flux:table>
                                    <flux:table.columns>
                                        @foreach ($table['columns'] as $column)
                                            <flux:table.column :align="$loop->first ? 'start' : 'end'">{{ $column }}</flux:table.column>
                                        @endforeach
                                    </flux:table.columns>
                                    <flux:table.rows>
                                        @foreach ($table['rows'] as $row)
                                            <flux:table.row>
                                                @foreach ($row as $cell)
                                                    <flux:table.cell :align="$loop->first ? 'start' : 'end'" @class(['wrap-anywhere' => $loop->first, 'tabular-nums' => ! $loop->first])>{{ $cell }}</flux:table.cell>
                                                @endforeach
                                            </flux:table.row>
                                        @endforeach
                                    </flux:table.rows>
                                </flux:table>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($this->isSearchConsole())
                    <flux:text size="sm">{{ __('webms::labels.analytics_gsc_lag') }}</flux:text>
                @endif
            @endif
        </div>
    </x-webms::card>
</div>
