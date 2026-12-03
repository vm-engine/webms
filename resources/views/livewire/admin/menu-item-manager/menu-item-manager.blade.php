<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-5 sm:space-y-6">

        {{-- Add root item form (hidden when adding a child/grandchild) --}}
        @webmsCan('webms.menu.update')
        @if ($addingChildFor === null)
            <x-webms::card :title="__('webms::labels.add_menu_item')">
                    @include('webms::livewire.admin.menu-item-manager._add-form', [
                        'targetType' => $newTargetType,
                        'wireModelLabel' => 'newLabel',
                        'wireModelType' => 'newTargetType',
                        'wireModelUrl' => 'newTargetUrl',
                        'wireModelTargetId' => 'newTargetId',
                        'wireModelNewTab' => 'newOpenNewTab',
                    ])
                </x-webms::card>
        @endif
        @endwebmsCan

        {{-- Items list --}}
        <x-webms::card :title="__('webms::labels.menu_items')"><div class="space-y-2" x-data="cmsSortableMenuItems()">
                @forelse($this->items as $item)
                    <div
                        class="rounded-lg border border-zinc-200 dark:border-zinc-700"
                        data-item-id="{{ $item->id }}"
                    >
                        @if ($editingId === $item->id)
                            {{-- Edit mode (level 0) --}}
                            @include('webms::livewire.admin.menu-item-manager._edit-form')
                        @else
                            {{-- View mode (level 0) --}}
                            <div class="flex items-center gap-3 px-4 py-3">
                                <span class="drag-handle cursor-grab text-zinc-400"><flux:icon.bars-3 class="size-4" /></span>
                                <div class="flex-1">
                                    <span class="text-sm font-medium">{{ $item->label }}</span>
                                    <span class="ml-2 text-xs text-zinc-400">
                                        {{ __('webms::labels.type_' . $item->target_type) }}{{ $item->target_url ? ': ' . $item->target_url : '' }}
                                    </span>
                                </div>
                                @include('webms::livewire.admin.menu-item-manager._item-actions', [
                                    'itemId' => $item->id,
                                    'itemToken' => $item->delete_token,
                                    'canAddSub' => true,
                                ])
                            </div>

                            {{-- Level-1 children --}}
                            @if ($item->children->isNotEmpty() || $addingChildFor === $item->id)
                                <div class="border-t border-zinc-100 pb-1 pl-6 pt-1 dark:border-zinc-800">
                                    @foreach ($item->children as $child)
                                        <div class="mt-1 rounded border border-zinc-100 dark:border-zinc-700/50">
                                            @if ($editingId === $child->id)
                                                {{-- Edit mode (level 1) --}}
                                                @include('webms::livewire.admin.menu-item-manager._edit-form')
                                            @else
                                                {{-- View mode (level 1) --}}
                                                <div class="flex items-center gap-3 px-4 py-2">
                                                    <flux:icon.arrow-turn-down-right class="size-3.5 text-zinc-300 dark:text-zinc-600" />
                                                    <div class="flex-1">
                                                        <span class="text-sm font-medium">{{ $child->label }}</span>
                                                        <span class="ml-2 text-xs text-zinc-400">
                                                            {{ __('webms::labels.type_' . $child->target_type) }}{{ $child->target_url ? ': ' . $child->target_url : '' }}
                                                        </span>
                                                    </div>
                                                    @include(
                                                        'webms::livewire.admin.menu-item-manager._item-actions',
                                                        [
                                                            'itemId' => $child->id,
                                                            'itemToken' => $child->delete_token,
                                                            'canAddSub' => true,
                                                        ]
                                                    )
                                                </div>

                                                {{-- Level-2 grandchildren --}}
                                                @if ($child->children->isNotEmpty() || $addingChildFor === $child->id)
                                                    <div
                                                        class="border-t border-zinc-100 pb-1 pl-6 pt-1 dark:border-zinc-800">
                                                        @foreach ($child->children as $grandchild)
                                                            <div class="mt-1 rounded bg-zinc-50 dark:bg-zinc-800/30">
                                                                @if ($editingId === $grandchild->id)
                                                                    {{-- Edit mode (level 2) --}}
                                                                    @include('webms::livewire.admin.menu-item-manager._edit-form')
                                                                @else
                                                                    {{-- View mode (level 2 — no add sub) --}}
                                                                    <div class="flex items-center gap-3 px-4 py-2">
                                                                        <flux:icon.arrow-turn-down-right class="size-3.5 text-zinc-300 dark:text-zinc-600" />
                                                                        <div class="flex-1">
                                                                            <span
                                                                                class="text-sm">{{ $grandchild->label }}</span>
                                                                            <span class="ml-2 text-xs text-zinc-400">
                                                                                {{ __('webms::labels.type_' . $grandchild->target_type) }}{{ $grandchild->target_url ? ': ' . $grandchild->target_url : '' }}
                                                                            </span>
                                                                        </div>
                                                                        @include(
                                                                            'webms::livewire.admin.menu-item-manager._item-actions',
                                                                            [
                                                                                'itemId' => $grandchild->id,
                                                                                'itemToken' => $grandchild->delete_token,
                                                                                'canAddSub' => false,
                                                                            ]
                                                                        )
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endforeach

                                                        {{-- Inline add grandchild form --}}
                                                        @webmsCan('webms.menu.update')
                                                        @if ($addingChildFor === $child->id)
                                                            @include(
                                                                'webms::livewire.admin.menu-item-manager._inline-add-form',
                                                                [
                                                                    'parentLabel' => $child->label,
                                                                ]
                                                            )
                                                        @endif
                                                        @endwebmsCan
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    @endforeach

                                    {{-- Inline add child form --}}
                                    @webmsCan('webms.menu.update')
                                    @if ($addingChildFor === $item->id)
                                        @include(
                                            'webms::livewire.admin.menu-item-manager._inline-add-form',
                                            [
                                                'parentLabel' => $item->label,
                                            ]
                                        )
                                    @endif
                                    @endwebmsCan
                                </div>
                            @endif
                        @endif
                    </div>
                @empty
                    <div class="py-8 text-center text-zinc-400">{{ __('webms::labels.no_items') }}</div>
                @endforelse
            </div>
        </x-webms::card>

        <div class="flex justify-start">
            <flux:button icon="arrow-left" :href="route('webms.admin.menu.index')" wire:navigate>{{ __('webms::labels.back') }}</flux:button>
        </div>
    </div>
</div>

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
        Alpine.data('cmsSortableMenuItems', () => ({
            init() {
                new Sortable(this.$el, {
                    animation: 150,
                    handle: '.drag-handle',
                    onEnd: () => {
                        const ids = Array.from(this.$el.querySelectorAll(':scope > [data-item-id]'))
                            .map(el => parseInt(el.dataset.itemId));
                        this.$wire.updateOrder(ids);
                    }
                });
            }
        }));
        };
    document.addEventListener('alpine:init', register);
    if (window.Alpine) {
        register();
    }
    })();
</script>
