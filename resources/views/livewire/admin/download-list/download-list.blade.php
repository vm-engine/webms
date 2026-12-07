<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            :total="$this->downloadList->total()"
            search="q"
        >
            <x-ui::filter-field model="filterVisibility" :label="__('webms::access.visibility')">
                <x-ui::adv-select wire:model.live="filterVisibility" :options="$this->visibilityOptions" :placeholder="__('webms::access.visibility')" />
            </x-ui::filter-field>
            <x-ui::filter-field model="filterStatus" :label="__('webms::labels.status')">
                <x-ui::adv-select wire:model.live="filterStatus" :options="$this->statusOptions" :placeholder="__('webms::labels.status')" />
            </x-ui::filter-field>

            <x-slot:actions>
                @webmsCan('webms.download.category.create')
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.download.form')"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endwebmsCan
            </x-slot:actions>
        </x-ui::filter-bar>

        <flux:card class="py-2!">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.title') }}</flux:table.column>
                <flux:table.column>{{ __('webms::access.visibility') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.files') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->downloadList as $i => $download)
                    <flux:table.row :key="'download-row-'.$download->id">
                        <flux:table.cell>{{ $download->title }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$download->visibility->value !== 'public' ? 'warning' : 'gray'">
                                <flux:icon
                                    :name="$download->visibility->value !== 'public' ? 'lock-closed' : 'lock-open'"
                                    variant="micro"
                                    class="me-1 inline size-3"
                                />{{ $download->visibility->label() }}
                            </x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $download->files_count }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$download->status === 'active' ? 'success' : 'gray'">{{ __('webms::labels.status_'.$download->status) }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1 max-sm:gap-3">
                                @if ($this->canManage($download, 'webms.download.category.update'))
                                    <x-webms::row-link
                                        :label="__('webms::labels.edit')"
                                        :href="route('webms.admin.download.form', ['id' => $download->id])"
                                    />
                                @endif
                                @webmsCan('webms.download.file.read|webms.download.file.update')
                                    <x-webms::row-link
                                        icon="folder-open"
                                        :label="__('webms::labels.manage_files')"
                                        :href="route('webms.admin.download.files', ['downloadId' => $download->id])"
                                    />
                                @endwebmsCan
                                @if ($this->canManage($download, 'webms.download.category.delete'))
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$download->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::labels.delete_download_title')"
                                        :message="__('webms::labels.delete_download_message', ['title' => $download->title])"
                                        :confirm-text="__('webms::labels.yes_delete')"
                                    />
                                @endif
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            colspan="5"
                        >
                            <x-webms::empty-list :title="__('webms::labels.empty_downloads')" :filtered="$this->hasActiveFilters()">
                                @webmsCan('webms.download.category.create')
                                    <flux:button
                                        variant="primary"
                                        icon="plus"
                                        :href="route('webms.admin.download.form')"
                                        wire:navigate
                                    >{{ __('webms::labels.add_download') }}</flux:button>
                                @endwebmsCan
                            </x-webms::empty-list>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-webms::list-footer :paginator="$this->downloadList" />
        </flux:card>
    </div>

</div>
