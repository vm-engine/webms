<!-- Notifications -->
<div
    wire:ignore
    {{-- Raw JSON literal, not Js::from()/@js(): those emit JSON.parse(...), and the
         CSP-safe Alpine evaluator has no `JSON` global (same as adv-select). --}}
    x-data="webmsToastrRoot({{ json_encode(
        collect(['success' => 'Success', 'info' => 'Information', 'danger' => 'Error', 'warning' => 'Warning'])->filter(fn($title, $variant) => session($variant))->map(fn($title, $variant) => ['variant' => $variant, 'title' => $title, 'message' => session($variant)])->values(),
    ) }})"
    @webms-notify.window="handleNotifyEvent($event)"
    x-init="initFlashNotifications()"
>

    <div
        class="webms-toastr-container"
        x-on:mouseenter="$dispatch('pause-auto-dismiss')"
        x-on:mouseleave="$dispatch('resume-auto-dismiss')"
    >
        <template
            x-for="(notification, index) in notifications"
            x-bind:key="notification.id"
        >
            <!-- root div holds all of the notifications  -->
            <div>
                <!-- Info Notification  -->
                <template x-if="notification.variant === 'info'">
                    <div
                        class="webms-toastr webms-toastr-info"
                        role="alert"
                        x-data="webmsToastrNotification(notification, displayDuration, removeNotification)"
                        x-cloak
                        x-show="isVisible"
                        x-on:pause-auto-dismiss.window="pause"
                        x-on:resume-auto-dismiss.window="resume"
                        x-transition:enter="transition duration-300 ease-out"
                        x-transition:enter-end="translate-y-0"
                        x-transition:enter-start="translate-y-8"
                        x-transition:leave="transition duration-300 ease-in"
                        x-transition:leave-end="-translate-x-24 opacity-0 md:translate-x-24"
                        x-transition:leave-start="translate-x-0 opacity-100"
                    >
                        <div class="webms-toastr-body">

                            <!-- Icon -->
                            <div
                                class="webms-toastr-icon-wrap"
                                aria-hidden="true"
                            >
                                <svg
                                    class="size-5"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </div>

                            <!-- Title & Message -->
                            <div class="webms-toastr-text">
                                <h3
                                    class="webms-toastr-title"
                                    x-cloak
                                    x-show="notification.title"
                                    x-text="notification.title"
                                ></h3>
                                <p
                                    class="webms-toastr-msg"
                                    x-cloak
                                    x-show="notification.message"
                                    x-text="notification.message"
                                ></p>
                            </div>

                            <!--Dismiss Button -->
                            <button
                                class="webms-toastr-dismiss"
                                type="button"
                                aria-label="dismiss notification"
                                x-on:click="dismiss"
                            >
                                <svg
                                    class="size-5 shrink-0"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

                <!-- Success Notification  -->
                <template x-if="notification.variant === 'success'">
                    <div
                        class="webms-toastr webms-toastr-success"
                        role="alert"
                        x-data="webmsToastrNotification(notification, displayDuration, removeNotification)"
                        x-cloak
                        x-show="isVisible"
                        x-on:pause-auto-dismiss.window="pause"
                        x-on:resume-auto-dismiss.window="resume"
                        x-transition:enter="transition duration-300 ease-out"
                        x-transition:enter-end="translate-y-0"
                        x-transition:enter-start="translate-y-8"
                        x-transition:leave="transition duration-300 ease-in"
                        x-transition:leave-end="-translate-x-24 opacity-0 md:translate-x-24"
                        x-transition:leave-start="translate-x-0 opacity-100"
                    >
                        <div class="webms-toastr-body">

                            <!-- Icon -->
                            <div
                                class="webms-toastr-icon-wrap"
                                aria-hidden="true"
                            >
                                <svg
                                    class="size-5"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </div>

                            <!-- Title & Message -->
                            <div class="webms-toastr-text">
                                <h3
                                    class="webms-toastr-title"
                                    x-cloak
                                    x-show="notification.title"
                                    x-text="notification.title"
                                ></h3>
                                <p
                                    class="webms-toastr-msg"
                                    x-cloak
                                    x-show="notification.message"
                                    x-text="notification.message"
                                ></p>
                            </div>

                            <!--Dismiss Button -->
                            <button
                                class="webms-toastr-dismiss"
                                type="button"
                                aria-label="dismiss notification"
                                x-on:click="dismiss"
                            >
                                <svg
                                    class="size-5 shrink-0"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

                <!-- Warning Notification  -->
                <template x-if="notification.variant === 'warning'">
                    <div
                        class="webms-toastr webms-toastr-warning"
                        role="alert"
                        x-data="webmsToastrNotification(notification, displayDuration, removeNotification)"
                        x-cloak
                        x-show="isVisible"
                        x-on:pause-auto-dismiss.window="pause"
                        x-on:resume-auto-dismiss.window="resume"
                        x-transition:enter="transition duration-300 ease-out"
                        x-transition:enter-end="translate-y-0"
                        x-transition:enter-start="translate-y-8"
                        x-transition:leave="transition duration-300 ease-in"
                        x-transition:leave-end="-translate-x-24 opacity-0 md:translate-x-24"
                        x-transition:leave-start="translate-x-0 opacity-100"
                    >
                        <div class="webms-toastr-body">

                            <!-- Icon -->
                            <div
                                class="webms-toastr-icon-wrap"
                                aria-hidden="true"
                            >
                                <svg
                                    class="size-5"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </div>

                            <!-- Title & Message -->
                            <div class="webms-toastr-text">
                                <h3
                                    class="webms-toastr-title"
                                    x-cloak
                                    x-show="notification.title"
                                    x-text="notification.title"
                                ></h3>
                                <p
                                    class="webms-toastr-msg"
                                    x-cloak
                                    x-show="notification.message"
                                    x-text="notification.message"
                                ></p>
                            </div>

                            <!--Dismiss Button -->
                            <button
                                class="webms-toastr-dismiss"
                                type="button"
                                aria-label="dismiss notification"
                                x-on:click="dismiss"
                            >
                                <svg
                                    class="size-5 shrink-0"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

                <!-- Danger Notification  -->
                <template x-if="notification.variant === 'danger'">
                    <div
                        class="webms-toastr webms-toastr-danger"
                        role="alert"
                        x-data="webmsToastrNotification(notification, displayDuration, removeNotification)"
                        x-cloak
                        x-show="isVisible"
                        x-on:pause-auto-dismiss.window="pause"
                        x-on:resume-auto-dismiss.window="resume"
                        x-transition:enter="transition duration-300 ease-out"
                        x-transition:enter-end="translate-y-0"
                        x-transition:enter-start="translate-y-8"
                        x-transition:leave="transition duration-300 ease-in"
                        x-transition:leave-end="-translate-x-24 opacity-0 md:translate-x-24"
                        x-transition:leave-start="translate-x-0 opacity-100"
                    >
                        <div class="webms-toastr-body">

                            <!-- Icon -->
                            <div
                                class="webms-toastr-icon-wrap"
                                aria-hidden="true"
                            >
                                <svg
                                    class="size-5"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </div>

                            <!-- Title & Message -->
                            <div class="webms-toastr-text">
                                <h3
                                    class="webms-toastr-title"
                                    x-cloak
                                    x-show="notification.title"
                                    x-text="notification.title"
                                ></h3>
                                <p
                                    class="webms-toastr-msg"
                                    x-cloak
                                    x-show="notification.message"
                                    x-text="notification.message"
                                ></p>
                            </div>

                            <!--Dismiss Button -->
                            <button
                                class="webms-toastr-dismiss"
                                type="button"
                                aria-label="dismiss notification"
                                x-on:click="dismiss"
                            >
                                <svg
                                    class="size-5 shrink-0"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

                <!-- Message Notification  -->
                <template x-if="notification.variant === 'message'">
                    <div
                        class="webms-toastr webms-toastr-message"
                        role="alert"
                        x-data="webmsToastrNotification(notification, displayDuration, removeNotification)"
                        x-cloak
                        x-show="isVisible"
                        x-on:pause-auto-dismiss.window="pause"
                        x-on:resume-auto-dismiss.window="resume"
                        x-transition:enter="transition duration-300 ease-out"
                        x-transition:enter-end="translate-y-0"
                        x-transition:enter-start="translate-y-8"
                        x-transition:leave="transition duration-300 ease-in"
                        x-transition:leave-end="-translate-x-24 opacity-0 md:translate-x-24"
                        x-transition:leave-start="translate-x-0 opacity-100"
                    >
                        <div class="webms-toastr-body">
                            <div class="webms-toastr-message-body">

                                <!-- Avatar -->
                                <img
                                    class="webms-toastr-avatar"
                                    alt="avatar"
                                    aria-hidden="true"
                                    x-cloak
                                    x-show="notification.sender.avatar"
                                    x-bind:src="notification.sender.avatar"
                                />
                                <div class="webms-toastr-sender">
                                    <!-- Title & Message -->
                                    <h3
                                        class="webms-toastr-sender-name"
                                        x-cloak
                                        x-show="notification.sender.name"
                                        x-text="notification.sender.name"
                                    ></h3>
                                    <p
                                        class="webms-toastr-msg"
                                        x-cloak
                                        x-show="notification.message"
                                        x-text="notification.message"
                                    ></p>

                                    <!-- Action Buttons -->
                                    <div class="webms-toastr-actions">
                                        <button
                                            class="webms-toastr-action"
                                            type="button"
                                        >Reply</button>
                                        <button
                                            class="webms-toastr-action webms-toastr-action-secondary"
                                            type="button"
                                            x-on:click="dismissDelayed()"
                                        >Dismiss</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Dismiss Button -->
                            <button
                                class="webms-toastr-dismiss"
                                type="button"
                                aria-label="dismiss notification"
                                x-on:click="dismiss"
                            >
                                <svg
                                    class="size-5 shrink-0"
                                    aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    fill="none"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

            </div>
        </template>
    </div>
</div>

