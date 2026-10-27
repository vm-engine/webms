<div x-data="{ pageName: '{{ $this->title() }}', drawerOpen: false }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])


    <x-webms::ui.confirm-dialog />

    <div class="space-y-5 sm:space-y-6">
        <x-webms::ui.panel :title="__('webms::labels.page_list')">
            <x-slot:toolbar>
                @webmsCan('webms.page.create')
                <a
                    class="btn primary w-full justify-center sm:w-auto"
                    href="{{ route('webms.admin.page.form') }}"
                    wire:navigate
                >
                    <span class="ph ph-plus"></span> {{ __('webms::labels.add') }}
                </a>
                @endwebmsCan
                <x-webms::ui.search-box
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                >
                    <x-slot:trailing>
                        <button
                            type="button"
                            class="btn"
                            @click="drawerOpen = true"
                        >
                            <span class="ph ph-funnel"></span>
                        </button>
                    </x-slot:trailing>
                </x-webms::ui.search-box>
            </x-slot:toolbar>

            <div class="webms-panel-body">
                <div class="max-w-full overflow-x-auto">
                    <table class="datatable min-w-full">
                        <thead>
                            <tr>
                                <th>
                                    <p>{{ __('webms::labels.title') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('webms::labels.slug') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('webms::labels.status') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('webms::labels.actions') }}</p>
                                </th>
                            </tr>
                        </thead>
                        <tbody
                            wire:key="page-rows-{{ $this->isSearching ? 'search' : 'tree' }}"
                            @unless ($this->isSearching) x-data="cmsSortablePageTree()" @endunless
                        >
                            @if ($this->isSearching)
                                {{-- Flat search results --}}
                                @forelse($this->pageList as $page)
                                    <tr>
                                        <td>{{ $page->title }}<x-webms::locale-badges :model="$page" /></td>
                                        <td><code class="text-xs">{{ $page->full_slug }}</code></td>
                                        <td>
                                            <x-webms::ui.badge :color="$this->statusColor($page->status)">
                                                {{ ucfirst($page->status) }}
                                            </x-webms::ui.badge>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                @if ($this->canManage($page, 'webms.page.create') && $page->acceptsChildrenFromCurrentUser())
                                                @if ($page->getDepth() < 2)
                                                    <a
                                                        class="btn-icon success has-tooltip group"
                                                        href="{{ route('webms.admin.page.form', ['parentId' => $page->id]) }}"
                                                        wire:navigate
                                                    >
                                                        <span class="ph ph-plus"></span>
                                                        <span
                                                            class="tooltip">{{ __('webms::labels.add_child_page') }}</span>
                                                    </a>
                                                @endif
                                                @endif
                                                @if ($this->canManage($page, 'webms.page.update'))
                                                <a
                                                    class="btn-icon warning has-tooltip group"
                                                    href="{{ route('webms.admin.page.form', ['id' => $page->id]) }}"
                                                    wire:navigate
                                                >
                                                    <span class="ph ph-pencil-simple"></span>
                                                    <span class="tooltip">{{ __('webms::labels.edit') }}</span>
                                                </a>
                                                @endif
                                                @if ($this->canManage($page, 'webms.page.delete'))
                                                <button
                                                    class="btn-icon danger has-tooltip group"
                                                    data-token="{{ $page->delete_token }}"
                                                    type="button"
                                                    @click="$dispatch('webms-confirm', {
                                                    title: '{{ __('webms::labels.delete_page_title') }}',
                                                    message: '{{ __('webms::labels.delete_page_message', ['title' => addslashes($page->title)]) }}',
                                                    confirmText: '{{ __('webms::labels.yes_delete') }}',
                                                    confirmColor: 'danger',
                                                    icon: 'ph ph-trash',
                                                    wireMethod: 'delete',
                                                    wireParams: [$el.dataset.token],
                                                    wireComponent: '{{ $this->getId() }}'
                                                })"
                                                >
                                                    <span class="ph ph-trash"></span>
                                                    <span class="tooltip">{{ __('webms::labels.delete') }}</span>
                                                </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td
                                            class="py-8 text-center text-gray-400"
                                            colspan="4"
                                        >
                                            {{ __('webms::labels.no_data') }}
                                        </td>
                                    </tr>
                                @endforelse
                            @else
                                {{-- Tree view --}}
                                @forelse($this->pageList as $root)
                                    {{-- Root (grandparent) row --}}
                                    <tr
                                        data-page-id="{{ $root->id }}"
                                        data-sort-group="root"
                                        wire:key="page-row-{{ $root->id }}"
                                    >
                                        <td class="font-medium">
                                            <span class="flex items-center gap-1.5">
                                                @if ($this->sortableGroups['root'] ?? false)
                                                    <span class="drag-handle cursor-grab text-gray-400" data-root-handle><span class="ph ph-dots-six-vertical"></span></span>
                                                @endif
                                                {{ $root->title }}<x-webms::locale-badges :model="$root" />
                                            </span>
                                        </td>
                                        <td><code class="text-xs">{{ $root->full_slug }}</code></td>
                                        <td>
                                            <x-webms::ui.badge :color="$this->statusColor($root->status)">
                                                {{ ucfirst($root->status) }}
                                            </x-webms::ui.badge>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                @if ($this->canManage($root, 'webms.page.create') && $root->acceptsChildrenFromCurrentUser())
                                                <a
                                                    class="btn-icon success has-tooltip group"
                                                    href="{{ route('webms.admin.page.form', ['parentId' => $root->id]) }}"
                                                    wire:navigate
                                                >
                                                    <span class="ph ph-plus"></span>
                                                    <span class="tooltip">{{ __('webms::labels.add_child_page') }}</span>
                                                </a>
                                                @endif
                                                @if ($this->canManage($root, 'webms.page.update'))
                                                <a
                                                    class="btn-icon warning has-tooltip group"
                                                    href="{{ route('webms.admin.page.form', ['id' => $root->id]) }}"
                                                    wire:navigate
                                                >
                                                    <span class="ph ph-pencil-simple"></span>
                                                    <span class="tooltip">{{ __('webms::labels.edit') }}</span>
                                                </a>
                                                @endif
                                                @if ($this->canManage($root, 'webms.page.delete'))
                                                <button
                                                    class="btn-icon danger has-tooltip group"
                                                    data-token="{{ $root->delete_token }}"
                                                    type="button"
                                                    @click="$dispatch('webms-confirm', {
                                                    title: '{{ __('webms::labels.delete_page_title') }}',
                                                    message: '{{ __('webms::labels.delete_page_message', ['title' => addslashes($root->title)]) }}',
                                                    confirmText: '{{ __('webms::labels.yes_delete') }}',
                                                    confirmColor: 'danger',
                                                    icon: 'ph ph-trash',
                                                    wireMethod: 'delete',
                                                    wireParams: [$el.dataset.token],
                                                    wireComponent: '{{ $this->getId() }}'
                                                })"
                                                >
                                                    <span class="ph ph-trash"></span>
                                                    <span class="tooltip">{{ __('webms::labels.delete') }}</span>
                                                </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @foreach ($root->children as $child)
                                        {{-- Child (parent) row — indented --}}
                                        <tr
                                            class="bg-gray-50/50 dark:bg-white/[0.02]"
                                            data-page-id="{{ $child->id }}"
                                            data-sort-group="{{ $root->id }}"
                                            wire:key="page-row-{{ $child->id }}"
                                        >
                                            <td>
                                                <span
                                                    class="flex items-center gap-1.5 pl-5 text-gray-500 dark:text-gray-400"
                                                >
                                                    @if ($this->sortableGroups[$root->id] ?? false)
                                                        <span class="drag-handle cursor-grab text-gray-400"><span class="ph ph-dots-six-vertical"></span></span>
                                                    @endif
                                                    <span
                                                        class="ph ph-arrow-elbow-down-right text-sm rotate-180 opacity-40"></span>
                                                    {{ $child->title }}<x-webms::locale-badges :model="$child" />
                                                </span>
                                            </td>
                                            <td><code class="text-xs">{{ $child->full_slug }}</code></td>
                                            <td>
                                                <x-webms::ui.badge :color="$this->statusColor($child->status)">
                                                    {{ ucfirst($child->status) }}
                                                </x-webms::ui.badge>
                                            </td>
                                            <td>
                                                <div class="text-center">
                                                    @if ($this->canManage($child, 'webms.page.create') && $child->acceptsChildrenFromCurrentUser())
                                                    <a
                                                        class="btn-icon success has-tooltip group"
                                                        href="{{ route('webms.admin.page.form', ['parentId' => $child->id]) }}"
                                                        wire:navigate
                                                    >
                                                        <span class="ph ph-plus"></span>
                                                        <span
                                                            class="tooltip">{{ __('webms::labels.add_child_page') }}</span>
                                                    </a>
                                                    @endif
                                                    @if ($this->canManage($child, 'webms.page.update'))
                                                    <a
                                                        class="btn-icon warning has-tooltip group"
                                                        href="{{ route('webms.admin.page.form', ['id' => $child->id]) }}"
                                                        wire:navigate
                                                    >
                                                        <span class="ph ph-pencil-simple"></span>
                                                        <span class="tooltip">{{ __('webms::labels.edit') }}</span>
                                                    </a>
                                                    @endif
                                                    @if ($this->canManage($child, 'webms.page.delete'))
                                                    <button
                                                        class="btn-icon danger has-tooltip group"
                                                        data-token="{{ $child->delete_token }}"
                                                        type="button"
                                                        @click="$dispatch('webms-confirm', {
                                                    title: '{{ __('webms::labels.delete_page_title') }}',
                                                    message: '{{ __('webms::labels.delete_page_message', ['title' => addslashes($child->title)]) }}',
                                                    confirmText: '{{ __('webms::labels.yes_delete') }}',
                                                    confirmColor: 'danger',
                                                    icon: 'ph ph-trash',
                                                    wireMethod: 'delete',
                                                    wireParams: [$el.dataset.token],
                                                    wireComponent: '{{ $this->getId() }}'
                                                })"
                                                    >
                                                        <span class="ph ph-trash"></span>
                                                        <span class="tooltip">{{ __('webms::labels.delete') }}</span>
                                                    </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @foreach ($child->children as $grandchild)
                                            {{-- Grandchild row — further indented, no "+" button --}}
                                            <tr
                                                class="bg-gray-50/80 dark:bg-white/[0.04]"
                                                data-page-id="{{ $grandchild->id }}"
                                                data-sort-group="{{ $child->id }}"
                                                wire:key="page-row-{{ $grandchild->id }}"
                                            >
                                                <td>
                                                    <span
                                                        class="flex items-center gap-1.5 pl-10 text-gray-400 dark:text-gray-500"
                                                    >
                                                        @if ($this->sortableGroups[$child->id] ?? false)
                                                            <span class="drag-handle cursor-grab text-gray-400"><span class="ph ph-dots-six-vertical"></span></span>
                                                        @endif
                                                        <span
                                                            class="ph ph-arrow-elbow-down-right text-sm rotate-180 opacity-40"></span>
                                                        {{ $grandchild->title }}<x-webms::locale-badges :model="$grandchild" />
                                                    </span>
                                                </td>
                                                <td><code class="text-xs">{{ $grandchild->full_slug }}</code></td>
                                                <td>
                                                    <x-webms::ui.badge :color="$this->statusColor($grandchild->status)">
                                                        {{ ucfirst($grandchild->status) }}
                                                    </x-webms::ui.badge>
                                                </td>
                                                <td>
                                                    <div class="text-center">
                                                        @if ($this->canManage($grandchild, 'webms.page.update'))
                                                        <a
                                                            class="btn-icon warning has-tooltip group"
                                                            href="{{ route('webms.admin.page.form', ['id' => $grandchild->id]) }}"
                                                            wire:navigate
                                                        >
                                                            <span class="ph ph-pencil-simple"></span>
                                                            <span class="tooltip">{{ __('webms::labels.edit') }}</span>
                                                        </a>
                                                        @endif
                                                        @if ($this->canManage($grandchild, 'webms.page.delete'))
                                                        <button
                                                            class="btn-icon danger has-tooltip group"
                                                            data-token="{{ $grandchild->delete_token }}"
                                                            type="button"
                                                            @click="$dispatch('webms-confirm', {
                                                    title: '{{ __('webms::labels.delete_page_title') }}',
                                                    message: '{{ __('webms::labels.delete_page_message', ['title' => addslashes($grandchild->title)]) }}',
                                                    confirmText: '{{ __('webms::labels.yes_delete') }}',
                                                    confirmColor: 'danger',
                                                    icon: 'ph ph-trash',
                                                    wireMethod: 'delete',
                                                    wireParams: [$el.dataset.token],
                                                    wireComponent: '{{ $this->getId() }}'
                                                })"
                                                        >
                                                            <span class="ph ph-trash"></span>
                                                            <span class="tooltip">{{ __('webms::labels.delete') }}</span>
                                                        </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @empty
                                    <tr>
                                        <td
                                            class="py-8 text-center text-gray-400"
                                            colspan="4"
                                        >
                                            {{ __('webms::labels.no_data') }}
                                        </td>
                                    </tr>
                                @endforelse
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </x-webms::ui.panel>
    </div>

    <x-webms::ui.drawer icon="ph ph-funnel" :title="__('webms::labels.advanced_filter')">
        <div class="mb-6">
            <label class="mb-2 block text-sm font-medium">{{ __('webms::labels.status') }}</label>
            <x-webms::ui.adv-select
                wire-model="filterStatus"
                :live="true"
                :options="$this->statusOptions"
            />
        </div>
    </x-webms::ui.drawer>
</div>

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
            // One Sortable for the whole tree; rows only move within their sibling group
            // (data-sort-group = parent id or "root"), so a page never changes parent.
            Alpine.data('cmsSortablePageTree', () => ({
                init() {
                    new Sortable(this.$el, {
                        animation: 150,
                        handle: '.drag-handle',
                        draggable: 'tr[data-sort-group]',
                        onMove: (evt) => evt.related.dataset.sortGroup === evt.dragged.dataset.sortGroup,
                        onEnd: (evt) => {
                            if (evt.oldIndex === evt.newIndex) {
                                return;
                            }
                            const group = evt.item.dataset.sortGroup;
                            const ids = Array.from(this.$el.querySelectorAll(`tr[data-sort-group="${group}"]`))
                                .map(el => parseInt(el.dataset.pageId));
                            this.$wire.updateOrder(group === 'root' ? null : parseInt(group), ids);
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
