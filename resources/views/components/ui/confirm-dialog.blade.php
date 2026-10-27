{{--
    Confirmation Dialog Component

    Usage:
    <x-webms::ui.confirm-dialog />

    Trigger from button:
    <button @click="$dispatch('webms-confirm', {
        title: 'Delete Item',
        message: 'Are you sure you want to delete this item?',
        onConfirm: () => { $wire.delete(itemId) }
    })">
        Delete
    </button>

    Or with custom properties:
    <button @click="$dispatch('webms-confirm', {
        title: 'Custom Title',
        message: 'Custom message',
        confirmText: 'Yes, do it',
        cancelText: 'No, cancel',
        confirmColor: 'danger',
        icon: 'ph ph-trash',
        onConfirm: () => { $wire.customAction() }
    })">
        Action
    </button>
--}}

<div
    style="display: none;"
    wire:ignore
    x-data="webmsConfirmDialog({{ json_encode(['title' => $title, 'message' => $message, 'confirmText' => $confirmText, 'cancelText' => $cancelText, 'confirmColor' => $confirmColor, 'icon' => $icon]) }})"
    @webms-confirm.window="open($event.detail)"
    @keydown.escape.window="show && close()"
    x-show="show"
    x-cloak
    x-on:webms-confirmed.window="close()"
>
    <!-- Backdrop -->
    <div
        class="webms-confirm-backdrop"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    ></div>

    <!-- Dialog Container -->
    <div
        class="webms-confirm-container"
        x-show="show"
        @click.self="cancel()"
    >
        <div
            class="webms-confirm-panel"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
        >
            <!-- Header -->
            <div class="webms-confirm-header">
                <div class="webms-confirm-header-left">
                    <div
                        class="webms-confirm-icon"
                        :class="{
                            'webms-confirm-danger': confirmColor === 'danger',
                            'webms-confirm-warning': confirmColor === 'warning',
                            'webms-confirm-primary': confirmColor === 'primary',
                            'webms-confirm-success': confirmColor === 'success'
                        }"
                    >
                        <i
                            class="text-lg"
                            :class="icon"
                        ></i>
                    </div>
                    <h3
                        class="webms-confirm-title"
                        x-text="title"
                    ></h3>
                </div>
                <button
                    class="webms-confirm-close"
                    type="button"
                    @click="cancel()"
                >
                    <span class="sr-only">{{ __('Close') }}</span>
                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>

            <!-- Body -->
            <div class="webms-confirm-body">
                <p
                    class="webms-confirm-message"
                    x-text="message"
                ></p>
            </div>

            <!-- Footer -->
            <div class="webms-confirm-footer">
                <button
                    class="webms-confirm-cancel"
                    type="button"
                    @click="cancel()"
                    x-text="cancelText"
                ></button>
                <button
                    class="webms-confirm-submit"
                    type="button"
                    :class="{
                        'webms-confirm-danger': confirmColor === 'danger',
                        'webms-confirm-warning': confirmColor === 'warning',
                        'webms-confirm-primary': confirmColor === 'primary',
                        'webms-confirm-success': confirmColor === 'success'
                    }"
                    @click="confirm()"
                >
                    <span
                        class="ph ph-spinner-gap webms-spin"
                        wire:loading
                    ></span>
                    <span x-text="confirmText">{{ $confirmText }}</span>
                </button>
            </div>
        </div>
    </div>
</div>

