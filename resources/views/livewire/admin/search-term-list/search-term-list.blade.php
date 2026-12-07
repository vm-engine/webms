<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            :total="$this->terms->total()"
            search="q"
        >
            @if (count($this->locales) > 1)
                <x-ui::filter-select model="locale" :label="__('webms::labels.language')">
                    <flux:select.option value="">{{ __('webms::labels.all_languages') }}</flux:select.option>
                    @foreach ($this->locales as $code)
                        <flux:select.option value="{{ $code }}">{{ strtoupper($code) }}</flux:select.option>
                    @endforeach
                </x-ui::filter-select>
            @endif
        </x-ui::filter-bar>

        <flux:card class="py-2!">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.search_term') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.language') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.search_hits') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.search_last_searched') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                @webmsCan('webms.search_term.update|webms.search_term.delete')
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
                @endwebmsCan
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
                        @webmsCan('webms.search_term.update|webms.search_term.delete')
                        <flux:table.cell>
                            <div class="flex justify-end gap-1 max-sm:gap-3">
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
                        @endwebmsCan
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            colspan="6"
                        >
                            <x-webms::empty-list :title="__('webms::labels.search_terms_empty')" :filtered="$this->hasActiveFilters()"></x-webms::empty-list>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
        </flux:card>

        @if ($this->terms->total() > 0)
            <x-ui::per-page-selector :paginator="$this->terms" />
        @endif
    </div>
</div>
