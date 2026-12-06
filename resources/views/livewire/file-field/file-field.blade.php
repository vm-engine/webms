<div class="webms-file-field">
    @if ($this->usesFileManager)
        <livewire:filemanager::file-picker
            wire:model="value"
            :label="$label"
            :accept="$accept"
            :folder="$folder"
            :picker-key="$pickerKey"
            wire:key="webms-file-picker-{{ $pickerKey ?: $this->getId() }}"
        />
    @else
        <flux:field>
            @if ($label !== '')
                <flux:label for="{{ $this->inputId }}">{{ $label }}</flux:label>
            @endif

            @if ($value !== '')
                <div class="flex items-center gap-3">
                    @if ($this->isImage)
                        <img
                            class="size-12 rounded border border-zinc-200 object-cover dark:border-zinc-700"
                            src="{{ $value }}"
                            alt=""
                        >
                    @endif
                    <a
                        class="text-sm underline"
                        href="{{ $value }}"
                        target="_blank"
                        rel="noopener"
                    >{{ basename(parse_url($value, PHP_URL_PATH) ?: $value) }}</a>
                    <flux:button
                        size="xs"
                        variant="ghost"
                        square
                        icon="x-mark"
                        aria-label="{{ __('webms::labels.remove') }}"
                        wire:click="clear"
                        tooltip="{{ __('webms::labels.remove') }}" />
                </div>
            @endif

            <flux:input
                id="{{ $this->inputId }}"
                type="file"
                wire:model="upload"
                :accept="$accept !== '*' ? $accept : null"
            />
            <flux:description
                wire:loading
                wire:target="upload"
            >{{ __('webms::labels.uploading') }}</flux:description>
            <flux:error name="upload" />
        </flux:field>
    @endif
</div>
