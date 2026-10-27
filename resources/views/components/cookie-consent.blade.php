<div
    class="webms-consent"
    role="dialog"
    aria-live="polite"
    aria-label="{{ __('webms::labels.consent_settings') }}"
    x-data="cmsConsent"
    x-show="open"
    x-cloak
    x-on:webms-consent-open.window="show"
>
    <p class="webms-consent__message">{{ __('webms::labels.consent_message') }}</p>
    <div class="webms-consent__actions">
        <button
            class="webms-consent__button webms-consent__button--reject"
            type="button"
            x-on:click="reject"
        >{{ __('webms::labels.consent_reject') }}</button>
        <button
            class="webms-consent__button webms-consent__button--accept"
            type="button"
            x-on:click="accept"
        >{{ __('webms::labels.consent_accept') }}</button>
    </div>
</div>

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
            Alpine.data('cmsConsent', () => ({
                open: !/(?:^|; )webms_consent=/.test(document.cookie),
                show() {
                    this.open = true;
                },
                accept() {
                    this.choose('granted');
                },
                reject() {
                    this.choose('denied');
                },
                choose(value) {
                    document.cookie = 'webms_consent=' + value + '; max-age=' + (180 * 24 * 60 * 60) +
                        '; path=/; SameSite=Lax';
                    if (typeof window.gtag === 'function') {
                        window.gtag('consent', 'update', {
                            analytics_storage: value
                        });
                    }
                    this.open = false;
                },
            }));
        };
        document.addEventListener('alpine:init', register);
        if (window.Alpine) {
            register();
        }
    })();
</script>
