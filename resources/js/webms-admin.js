/**
 * vm-engine/webms admin: Alpine.data() registrations for the <x-webms::ui.*> kit
 * (ported from vm-engine/synapse's synapse-components.js) plus the CMS admin
 * helpers. Loaded by the admin layout before Livewire starts Alpine.
 *
 * Values from Blade reach these through x-data arguments as json_encode()d
 * literals: the CSP-safe Alpine build has no JSON global, so never @js() there.
 * The datepicker uses window.flatpickr (vendored, loaded by the layout).
 */
document.addEventListener('livewire:init', () => {
    Livewire.hook("component.init", ({ component }) => {
        const wire = component.$wire;

        component.$wire = component.el.$wire = new Proxy(wire, {
            get(target, property) {
                if (typeof property === "string" && property in Object.prototype) {
                    return Object.prototype[property];
                }

                return wire[property];
            },
            set(target, property, value) {
                wire[property] = value;

                return true;
            },
        });
    });
});

const registerWebmsAdmin = () => {
    Alpine.data('webmsAdvSelect', (preload, multiple, searchMethod, loadMethod, wireModel, labelField,
        valueField,
        staticOptions, minSearchLength, isLive, allowCreate, autoLoad, disabled) => ({
        search: '',
        results: [],
        selected: preload,
        multiple,
        open: false,
        searchMethod,
        loadMethod,
        wireModel,
        labelField,
        valueField,
        staticOptions,
        minSearchLength,
        isLive,
        allowCreate,
        autoLoad,
        disabled,

        async init() {
            if (this.autoLoad && this.selected.length === 0) {
                await this.loadInitialValues();
            }

            if (this.selected && this.selected.length > 0) {
                this.syncWithWire();
            }

            Livewire.interceptMessage(({
                onSuccess
            }) => {
                onSuccess(() => {
                    if (document.activeElement === this.$refs.search &&
                        this.search
                        .length > 0) {
                        this.open = true;
                    }
                });
            });

            window.addEventListener('reset-tag-input', () => {
                this.clearSelection();
            });
        },

        async loadInitialValues() {
            if (!this.$wire) return;

            try {
                const currentValue = this.$wire.get(this.wireModel);

                if (currentValue === null || currentValue === undefined || (Array
                        .isArray(
                            currentValue) && currentValue.length === 0)) {
                    return;
                }

                const values = Array.isArray(currentValue) ? currentValue : [
                    currentValue
                ];

                const foundInStatic = [];
                for (const val of values) {
                    const found = this.staticOptions.find(o => o[this.valueField] ==
                        val);
                    if (found) {
                        foundInStatic.push(found);
                    }
                }

                if (foundInStatic.length === values.length) {
                    this.selected = foundInStatic;
                    return;
                }

                if (this.loadMethod && this.$wire?.call) {
                    const loaded = await this.$wire.call(this.loadMethod, this
                        .multiple ? values :
                        values[0]);

                    if (loaded) {
                        this.selected = Array.isArray(loaded) ? loaded : [loaded];
                        return;
                    }
                }

                this.selected = values.map(val => ({
                    [this.valueField]: val,
                    [this.labelField]: val
                }));
            } catch (e) {
                console.error('Error loading initial values:', e);
            }
        },

        focusInput() {
            if (this.disabled) return;
            this.open = true;
            this.$nextTick(() => this.$refs.search?.focus());
        },

        toggleOpen() {
            if (this.disabled) return;
            if (this.open) {
                this.open = false;
                this.$refs.search?.blur();
            } else {
                this.focusInput();
            }
        },

        async fetch() {
            const query = this.search.toLowerCase();

            let staticResults = this.staticOptions.filter(o =>
                o[this.labelField].toLowerCase().includes(query)
            );

            if (this.searchMethod && query.length > this.minSearchLength && this.$wire
                ?.call) {
                try {
                    const res = await this.$wire.call(this.searchMethod, this.search);
                    const remoteResults = Array.isArray(res) ? res : [];
                    const merged = [...staticResults];
                    for (const r of remoteResults) {
                        if (!merged.find(o => o[this.valueField] == r[this
                                .valueField])) {
                            merged.push(r);
                        }
                    }
                    this.results = merged;
                } catch (e) {
                    console.error('search error', e);
                    this.results = staticResults;
                }
            } else {
                this.results = staticResults;
            }
        },

        /** Indents a tree option by its `depth` (0 = top level); the label itself stays bare. */
        optionIndent(item) {
            const depth = Number(item.depth) || 0;
            return depth > 0 ? { paddingInlineStart: `${0.5 + depth}rem` } : {};
        },

        select(item) {
            if (this.multiple) {
                if (!this.selected.find(i => i[this.valueField] == item[this.valueField])) {
                    this.selected.push(item);
                }
            } else {
                this.selected = [item];
                this.$refs.search.blur();
            }
            this.search = '';
            this.results = [];
            this.open = false;
            this.syncWithWire();
        },

        createNew() {
            if (!this.allowCreate || !this.search.trim()) return;

            const newItem = {
                [this.valueField]: this.search.trim(),
                [this.labelField]: this.search.trim()
            };

            this.staticOptions.push(newItem);
            this.select(newItem);
        },

        handleKeydown(e) {
            if (e.key === 'Enter' && this.allowCreate && this.search.trim() && this.results
                .length === 0) {
                e.preventDefault();
                this.createNew();
            }
            if (e.key === 'Escape') {
                this.open = false;
                this.$refs.search.blur();
            }
        },

        remove(index) {
            this.selected.splice(index, 1);
            this.syncWithWire();
        },

        clearSelection() {
            this.selected = [];
            this.syncWithWire();
            this.focusInput();
        },

        syncWithWire() {
            if (!this.$wire) return;

            const ids = this.selected.map(i => i[this.valueField]);

            if (!this._initialized) {
                this._initialized = true;
                if (ids.length === 0) return;
            }

            this.$wire.set(this.wireModel, this.multiple ? ids : (ids.length > 0 ? ids[0] :
                    null), this
                .isLive);
        },
    }));

    Alpine.data('webmsConfirmDialog', (defaults) => ({
        show: false,
        defaults,
        title: defaults.title,
        message: defaults.message,
        confirmText: defaults.confirmText,
        cancelText: defaults.cancelText,
        confirmColor: defaults.confirmColor,
        icon: defaults.icon,
        onConfirm: null,
        onCancel: null,
        wireMethod: null,
        wireParams: null,
        wireComponent: null,
        open(data) {
            this.title = data.title || this.defaults.title;
            this.message = data.message || this.defaults.message;
            this.confirmText = data.confirmText || this.defaults.confirmText;
            this.cancelText = data.cancelText || this.defaults.cancelText;
            this.confirmColor = data.confirmColor || this.defaults.confirmColor;
            this.icon = data.icon || this.defaults.icon;
            this.onConfirm = data.onConfirm || null;
            this.onCancel = data.onCancel || null;
            this.wireMethod = data.wireMethod || null;
            this.wireParams = data.wireParams || null;
            this.wireComponent = data.wireComponent || null;
            this.show = true;
        },
        close() {
            this.show = false;
        },
        confirm() {
            if (this.wireMethod && this.wireComponent) {
                const component = Livewire.find(this.wireComponent);
                if (component && typeof component[this.wireMethod] === 'function') {
                    if (this.wireParams && Array.isArray(this.wireParams)) {
                        component[this.wireMethod](...this.wireParams);
                    } else {
                        component[this.wireMethod]();
                    }
                }
            } else if (this.onConfirm && typeof this.onConfirm === 'function') {
                this.onConfirm();
            }
        },
        cancel() {
            if (this.onCancel && typeof this.onCancel === 'function') {
                this.onCancel();
            }
            this.close();
        }
    }));

    Alpine.data('webmsModal', (name) => ({
        show: false,
        open() {
            this.show = true;
            // Focus the first [autofocus] field once visible: HTML autofocus only
            // fires on page load, and CSP attributes can't hold a $nextTick callback.
            this.$nextTick(() => this.$el.querySelector('[autofocus]')?.focus());
        },
        close() {
            if (!this.show) return;
            this.show = false;
            this.$dispatch('closed-modal-' + name);
        }
    }));

    Alpine.data('webmsToastrNotification', (notification, displayDuration, removeNotification) => ({
        isVisible: false,
        timeout: null,
        init() {
            this.$nextTick(() => {
                this.isVisible = true;
            });
            this.timeout = setTimeout(() => {
                this.isVisible = false;
                removeNotification(notification.id);
            }, displayDuration);
        },
        pause() {
            clearTimeout(this.timeout);
        },
        resume() {
            this.timeout = setTimeout(() => {
                this.isVisible = false;
                removeNotification(notification.id);
            }, displayDuration);
        },
        dismiss() {
            this.isVisible = false;
            removeNotification(notification.id);
        },
        dismissDelayed(delay = 400) {
            this.isVisible = false;
            setTimeout(() => removeNotification(notification.id), delay);
        },
    }));

    Alpine.data('webmsToastrRoot', (flashNotifications) => ({
        notifications: [],
        displayDuration: 8000,
        soundEffect: false,

        init() {
            // Children call removeNotification() without a receiver; under the CSP
            // evaluator `this` would be the merged scope, where any Alpine.data()
            // registered as "notifications" shadows this component's array.
            this.removeNotification = this.removeNotification.bind(this);
        },

        initFlashNotifications() {
            flashNotifications.forEach((notification) => this.addNotification(
                notification));
        },

        handleNotifyEvent(event) {
            const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
            this.addNotification({
                variant: detail.variant,
                sender: detail.sender,
                title: detail.title,
                message: detail.message,
            });
        },

        addNotification({
            variant = 'info',
            sender = null,
            title = null,
            message = null
        }) {
            const id = Date.now()
            const notification = {
                id,
                variant,
                sender,
                title,
                message
            }

            // Keep only the most recent 20 notifications
            if (this.notifications.length >= 20) {
                this.notifications.splice(0, this.notifications.length - 19)
            }

            // Add the new notification to the notifications stack
            this.notifications.push(notification)

            if (this.soundEffect) {
                // Play the notification sound
                const notificationSound = new Audio(
                    'https://res.cloudinary.com/ds8pgw1pf/video/upload/v1728571480/penguinui/component-assets/sounds/ding.mp3'
                )
                notificationSound.play().catch((error) => {
                    console.error('Error playing the sound:', error)
                })
            }
        },
        removeNotification(id) {
            setTimeout(() => {
                this.notifications = this.notifications.filter(
                    (notification) => notification.id !== id,
                )
            }, 400);
        },
    }));

    Alpine.data('webmsTogglerInline', (checkedValue) => ({
        active: checkedValue,
        init() {
            this.active = this.$el.dataset.checked === 'true';
            new MutationObserver(() => {
                this.active = this.$el.dataset.checked === 'true';
            }).observe(this.$el, {
                attributes: true,
                attributeFilter: ['data-checked']
            });
        }
    }));

    Alpine.data('webmsToggler', (initialActive) => ({
        active: initialActive,
    }));

    /** <x-webms::ui.drawer name="…">: owns its `drawerOpen`, opened/closed by window events bound in the view. */
    Alpine.data('webmsDrawer', () => ({
        drawerOpen: false,
    }));
};

if (window.Alpine) {
    registerWebmsAdmin();
} else {
    document.addEventListener('alpine:init', registerWebmsAdmin);
}

// RemembersQueryParams: when a list component restores filters from the session,
// Livewire's #[Url] tracking never writes them to the address bar. Merge them in so
// the URL matches what's on screen (and can be shared/bookmarked).
window.addEventListener("webms-restored-query", (event) => {
    const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
    const query = detail && detail.query;
    if (!query) return;

    const url = new URL(window.location.href);
    Object.entries(query).forEach(([key, value]) => url.searchParams.set(key, value));
    window.history.replaceState(window.history.state, "", url);
});
