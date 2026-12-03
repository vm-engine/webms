/**
 * vm-engine/webms admin bootstrap: the Livewire $wire proxy fix and query-string
 * restore. The UI kit comes from vm-engine/ui-kit; CMS helpers live in webms-admin-cms.js.
 * Values from Blade reach Alpine.data() as json_encode()d literals: the CSP-safe
 * Alpine build has no JSON global, so never @js() there.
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
