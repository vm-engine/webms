{{--
    Page builder region. Edit mode is rendered inside the builder canvas Livewire component:
    wire:sort / wire:click target its methods, @click targets its cmsBuilderCanvas Alpine data.
    Widget HTML comes from the CMS widget components (never raw user input).
--}}
@if ($editing)
    <section
        class="webms-builder-region relative rounded-xl border-2 border-dashed border-sky-300 p-3 {{ $regionClass }}"
        data-region="{{ $name }}"
    >
        <div class="mb-2 flex items-center justify-between text-xs font-semibold uppercase tracking-wide text-sky-600">
            <span>{{ $label }}</span>
            <button
                class="rounded px-2 py-1 hover:bg-sky-50"
                type="button"
                data-region="{{ $name }}"
                @click="editRegion"
            ><flux:icon.paint-brush class="inline-block align-text-bottom" style="width:1rem;height:1rem" /> {{ __('webms::builder.style') }}</button>
        </div>
        <div
            class="min-h-16 space-y-3"
            wire:sort="moveWidget"
            wire:sort:group="webms-builder"
            wire:sort:group-id="{{ $name }}"
        >
            @foreach ($items as $item)
                <div
                    class="webms-builder-widget group relative rounded-lg outline-2 outline-offset-2 outline-transparent hover:outline-sky-400 {{ $item['class'] }}"
                    wire:key="builder-widget-{{ $item['id'] }}"
                    wire:sort:item="{{ $item['id'] }}"
                >
                    <div
                        class="absolute end-2 top-2 z-10 hidden items-center gap-1 rounded-md bg-sky-600 px-1 py-0.5 text-white shadow group-hover:flex">
                        <span
                            class="cursor-grab px-1"
                            wire:sort:handle
                            aria-hidden="true"
                        ><flux:icon.bars-3 class="inline-block align-text-bottom" style="width:1rem;height:1rem" /></span>
                        <span class="px-1 text-xs">{{ $item['label'] }}</span>
                        <span
                            class="flex items-center gap-1"
                            wire:sort:ignore
                        >
                            <button
                                class="px-1"
                                type="button"
                                data-widget="{{ $item['id'] }}"
                                aria-label="{{ __('webms::builder.settings') }}"
                                @click="select"
                            ><flux:icon.cog-6-tooth class="inline-block align-text-bottom" style="width:1rem;height:1rem" /></button>
                            <button
                                class="px-1"
                                type="button"
                                aria-label="{{ __('webms::builder.duplicate') }}"
                                wire:click="duplicateWidget('{{ $item['id'] }}')"
                            ><flux:icon.document-duplicate class="inline-block align-text-bottom" style="width:1rem;height:1rem" /></button>
                            <button
                                class="px-1"
                                type="button"
                                data-widget="{{ $item['id'] }}"
                                data-label="{{ $item['label'] }}"
                                aria-label="{{ __('webms::builder.remove') }}"
                                @click="remove"
                            ><flux:icon.trash class="inline-block align-text-bottom" style="width:1rem;height:1rem" /></button>
                        </span>
                    </div>
                    @if ($item['heading'] !== '')
                        <h2 class="webms-widget__heading webms-builder-widget__heading">{{ $item['heading'] }}</h2>
                    @endif
                    @if ($item['empty'])
                        <div class="rounded-lg border border-dashed border-gray-300 p-4 text-sm text-gray-500">
                            <flux:icon :icon="$item['icon']" class="inline-block align-text-bottom" style="width:1rem;height:1rem" /> {{ $item['label'] }} —
                            {{ __('webms::builder.widget_empty') }}
                        </div>
                    @elseif ($item['html'] !== null)
                        {!! $item['html'] !!}
                    @else
                        <div class="rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                            <flux:icon.exclamation-triangle class="inline-block align-text-bottom" style="width:1rem;height:1rem" /> {{ __('webms::builder.widget_failed') }}
                            ({{ $item['label'] }})
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        <button
            class="mt-3 w-full rounded-lg border border-dashed border-sky-300 py-2 text-sm text-sky-600 hover:bg-sky-50"
            type="button"
            data-region="{{ $name }}"
            @click="add"
        ><flux:icon.plus class="inline-block align-text-bottom" style="width:1rem;height:1rem" /> {{ __('webms::builder.add_widget') }}</button>
    </section>
@else
    <section class="webms-builder-region webms-builder-region--{{ $name }} {{ $regionClass }}">
        @foreach ($visibleItems() as $item)
            <div class="webms-builder-widget {{ $item['class'] }}">
                @if ($item['heading'] !== '')
                    <h2 class="webms-widget__heading webms-builder-widget__heading">{{ $item['heading'] }}</h2>
                @endif
                {!! $item['html'] !!}
            </div>
        @endforeach
    </section>
@endif
