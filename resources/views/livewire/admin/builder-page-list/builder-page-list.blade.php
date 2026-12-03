<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <flux:heading size="lg">{{ __('webms::builder.list') }}</flux:heading>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <flux:input
                    class="sm:w-64"
                    icon="magnifying-glass"
                    clearable
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                />
                @webmsCan('webms.builder.create')
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.builder.form')"
                        wire:navigate
                    >{{ __('webms::builder.add') }}</flux:button>
                @endwebmsCan
            </div>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.title') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.slug') }}</flux:table.column>
                <flux:table.column>{{ __('webms::builder.template') }}</flux:table.column>
                <flux:table.column>{{ __('webms::builder.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->pages as $page)
                    <flux:table.row :key="'builder-page-'.$page->id">
                        <flux:table.cell>{{ $page->title }}</flux:table.cell>
                        <flux:table.cell><code class="text-xs">/{{ $page->slug }}</code></flux:table.cell>
                        <flux:table.cell>{{ $page->template }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex flex-wrap gap-1">
                                <x-webms::status-badge :color="$page->status === 'published' ? 'success' : 'gray'">{{ __('webms::builder.status_'.$page->status) }}</x-webms::status-badge>
                                @if ($page->status === 'published' && $page->hasUnpublishedChanges())
                                    <x-webms::status-badge color="warning">{{ __('webms::builder.unpublished_changes') }}</x-webms::status-badge>
                                @endif
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1">
                                @webmsCan('webms.builder.update')
                                    {{-- Full page load on purpose: the editor ships its own scripts. --}}
                                    <flux:tooltip :content="__('webms::builder.open_builder')">
                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            square
                                            icon="squares-2x2"
                                            :aria-label="__('webms::builder.open_builder')"
                                            :href="route('webms.admin.builder.editor', ['id' => $page->id])"
                                        />
                                    </flux:tooltip>
                                    <x-webms::row-link
                                        :label="__('webms::labels.edit')"
                                        :href="route('webms.admin.builder.form', ['id' => $page->id])"
                                    />
                                @endwebmsCan
                                @webmsCan('webms.builder.delete')
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$page->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::builder.delete_title')"
                                        :message="__('webms::builder.delete_message', ['name' => $page->title])"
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
                            colspan="5"
                        >{{ __('webms::labels.no_data') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <flux:pagination :paginator="$this->pages" />
    </flux:card>
</div>
