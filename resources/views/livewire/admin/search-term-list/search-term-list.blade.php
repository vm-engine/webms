<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <flux:heading size="lg">{{ __('webms::labels.search_term_list') }}</flux:heading>
            <div class="flex flex-wrap items-center gap-2">
                @if (count($this->locales) > 1)
                    <flux:select
                        class="w-40"
                        wire:model.live="locale"
                        :aria-label="__('webms::labels.language')"
                    >
                        <flux:select.option value="">{{ __('webms::labels.all_languages') }}</flux:select.option>
                        @foreach ($this->locales as $code)
                            <flux:select.option value="{{ $code }}">{{ strtoupper($code) }}</flux:select.option>
                        @endforeach
                    </flux:select>
                @endif
                <flux:input
                    class="sm:w-64"
                    icon="magnifying-glass"
                    clearable
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                />
            </div>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.search_term') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.language') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.search_hits') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.search_last_searched') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->terms as $term)
                    <flux:table.row :key="'term-'.$term->id">
                        <flux:table.cell>{{ $term->term }}</flux:table.cell>
                        <flux:table.cell>{{ strtoupper($term->locale) }}</flux:table.cell>
                        <flux:table.cell>{{ $term->hits }}</flux:table.cell>
                        <flux:table.cell>{{ $term->last_searched_at?->diffForHumans() ?? '-' }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$term->is_hidden ? 'gray' : 'success'">{{ $term->is_hidden ? __('webms::labels.search_term_hidden') : __('webms::labels.search_term_visible') }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1">
                                @webmsCan('webms.search_term.update')
                                    <flux:button
                                        size="xs"
                                        wire:click="toggleHidden({{ (int) $term->id }})"
                                    >{{ $term->is_hidden ? __('webms::labels.search_term_unhide') : __('webms::labels.search_term_hide') }}</flux:button>
                                @endwebmsCan
                                @webmsCan('webms.search_term.delete')
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$term->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::labels.delete')"
                                        :message="__('webms::labels.search_term_delete_confirm')"
                                        :confirm-text="__('webms::labels.yes_delete')"
                                    />
                                @endwebmsCan
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            class="py-8 text-center text-zinc-400"
                            colspan="6"
                        >{{ __('webms::labels.search_terms_empty') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-ui::per-page-selector :paginator="$this->terms" />
    </flux:card>
</div>
