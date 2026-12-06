<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            :total="$this->sectionList->total()"
            search="q"
        >
            <x-ui::filter-field model="filterStatus" :label="__('webms::labels.status')">
                <x-ui::adv-select wire:model.live="filterStatus" :options="$this->statusOptions" :placeholder="__('webms::labels.status')" />
            </x-ui::filter-field>

            <x-slot:actions>
                @webmsCan('webms.article.section.create')
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.section.form')"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endwebmsCan
            </x-slot:actions>
        </x-ui::filter-bar>

        <flux:card class="py-2!">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>No.</flux:table.column>
                <flux:table.column>{{ __('webms::labels.title') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.slug') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.categories') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.articles') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->sectionList as $i => $section)
                    <flux:table.row :key="'section-row-'.$section->id">
                        <flux:table.cell>{{ $this->sectionList->firstItem() + $i }}</flux:table.cell>
                        <flux:table.cell>{{ $section->title }}</flux:table.cell>
                        <flux:table.cell><code class="text-xs">{{ $section->slug }}</code></flux:table.cell>
                        <flux:table.cell>{{ $section->categories_count }}</flux:table.cell>
                        <flux:table.cell>{{ $section->articles_count }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$section->status === 'published' ? 'success' : 'gray'">{{ ucfirst($section->status) }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1">
                                @if ($this->canManage($section, 'webms.article.section.update'))
                                    <x-webms::row-link
                                        :label="__('webms::labels.edit')"
                                        :href="route('webms.admin.section.form', ['id' => $section->id])"
                                    />
                                @endif
                                @webmsCan('webms.article.section.read')
                                    <x-webms::row-link
                                        icon="folder"
                                        :label="__('webms::labels.manage_categories')"
                                        :href="route('webms.admin.category.index', ['sectionId' => $section->id])"
                                    />
                                @endwebmsCan
                                @webmsCan('webms.article.read')
                                    <x-webms::row-link
                                        icon="newspaper"
                                        :label="__('webms::labels.view_articles')"
                                        :href="route('webms.admin.section.article.index', ['sectionId' => $section->id])"
                                    />
                                @endwebmsCan
                                @if ($this->canManage($section, 'webms.article.section.delete'))
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$section->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::labels.delete_section_title')"
                                        :message="__('webms::labels.delete_section_message', ['title' => $section->title])"
                                        :confirm-text="__('webms::labels.yes_delete')"
                                    />
                                @endif
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            class="py-8 text-center text-zinc-400"
                            colspan="7"
                        >{{ __('webms::labels.no_data') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-webms::list-footer :paginator="$this->sectionList" />
        </flux:card>
    </div>

</div>
