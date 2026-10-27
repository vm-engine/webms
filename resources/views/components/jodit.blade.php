<x-webms::ui.rte
    :field="$name"
    :value="$value"
    :height="$height"
    :buttons="$buttons()"
    :extension="$extension()"
    :extension-config="$extensionConfig()"
/>

@if ($usesFileManager())
    {{-- Dedicated file-manager picker for the Jodit image/file buttons (modal only, form row hidden) --}}
    <div class="{{ $pickerClass() }} webms-jodit-picker">
        <livewire:filemanager::file-picker
            :picker-key="$pickerKey()"
            wire:key="jodit-fm-picker-{{ $name }}"
        />
    </div>
@endif
