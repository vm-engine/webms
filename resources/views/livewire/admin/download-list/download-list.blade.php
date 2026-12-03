<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <flux:heading size="lg">{{ __('webms::labels.download_list') }}</flux:heading>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <flux:input
                    class="sm:w-64"
                    icon="magnifying-glass"
                    clearable
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                />
                <flux:modal.trigger name="download-filters">
                    <flux:button
                        icon="funnel"
                        :aria-label="__('webms::labels.advanced_filter')"
                    />
                </flux:modal.trigger>
                @webmsCan('webms.download.category.create')
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.download.form')"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endwebmsCan
            </div>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>No.</flux:table.column>
                <flux:table.column>{{ __('webms::labels.title') }}</flux:table.column>
                <flux:table.column>{{ __('webms::access.visibility') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.files') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->downloadList as $i => $download)
                    <flux:table.row :key="'download-row-'.$download->id">
                        <flux:table.cell>{{ $this->downloadList->firstItem() + $i }}</flux:table.cell>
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
                            <x-webms::status-badge :color="$download->status === 'active' ? 'success' : 'gray'">{{ ucfirst($download->status) }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1">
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
                            class="py-8 text-center text-zinc-400"
                            colspan="6"
                        >{{ __('webms::labels.no_downloads') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-webms::list-footer :paginator="$this->downloadList" />
    </flux:card>

    <flux:modal
        name="download-filters"
        flyout
        class="w-80"
    >
        <div class="space-y-6">
            <flux:heading size="lg">{{ __('webms::labels.advanced_filter') }}</flux:heading>
            <flux:field>
                <flux:label>{{ __('webms::access.visibility') }}</flux:label>
                <x-ui::adv-select
                    wire:model.live="filterVisibility"
                    :options="$this->visibilityOptions"
                />
            </flux:field>
            <flux:field>
                <flux:label>{{ __('webms::labels.status') }}</flux:label>
                <x-ui::adv-select
                    wire:model.live="filterStatus"
                    :options="$this->statusOptions"
                />
            </flux:field>
        </div>
    </flux:modal>
</div>
