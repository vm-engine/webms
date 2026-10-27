@if ($album)

    <div class="webms-album-viewer">
        <nav
            class="webms-breadcrumb"
            aria-label="{{ __('webms::labels.breadcrumb') }}"
        >
            <ol class="webms-breadcrumb__list">
                <li class="webms-breadcrumb__item"><a
                        href="{{ \VmEngine\WebMS\Support\CmsUrl::to('/') }}"
                        class="webms-breadcrumb__link"
                    >{{ __('webms::labels.home') }}</a></li>
                <li class="webms-breadcrumb__item"><a
                        href="{{ $galleryUrl }}"
                        class="webms-breadcrumb__link"
                    >{{ __('webms::labels.gallery') }}</a></li>
                <li
                    class="webms-breadcrumb__item webms-breadcrumb__item--active"
                    aria-current="page"
                >{{ $album->translate('title') }}</li>
            </ol>
        </nav>

        <header class="webms-album__header">
            <h1 class="webms-album__title">{{ $album->translate('title') }}</h1>
            @if ($album->translate('description'))
                <div class="webms-album__description">{{ $album->translate('description') }}</div>
            @endif
        </header>

        <x-webms::field-filters :filter="$fieldFilter" />

        <div
            x-data="cmsAlbumViewer({{ json_encode($lightboxImages) }})"
            @keydown.escape.window="open && close()"
            @keydown.arrow-left.window="open && prev()"
            @keydown.arrow-right.window="open && next()"
        >
            <div class="webms-gallery-grid">
                @forelse($lightboxImages as $idx => $img)
                    <figure
                        class="webms-gallery-item"
                        id="item-{{ $img['id'] }}"
                        role="button"
                        tabindex="0"
                        @click="show({{ $idx }})"
                        @keydown.enter="show({{ $idx }})"
                    >
                        <div class="webms-gallery-item__link">
                            <img
                                src="{{ $img['thumb'] }}"
                                alt="{{ $img['title'] ?: $album->translate('title') }}"
                                class="webms-gallery-item__image"
                                loading="lazy"
                            />
                        </div>
                        @if ($img['caption'])
                            <figcaption class="webms-gallery-item__caption">{{ $img['caption'] }}</figcaption>
                        @endif
                    </figure>
                @empty
                    <div class="webms-empty">{{ __('webms::labels.no_images') }}</div>
                @endforelse
            </div>

            {{-- Lightbox --}}
            <div
                class="webms-lightbox"
                x-show="open"
                x-cloak
                x-transition:enter="webms-lightbox--enter"
                x-transition:enter-start="webms-lightbox--hidden"
                x-transition:enter-end="webms-lightbox--visible"
                x-transition:leave="webms-lightbox--enter"
                x-transition:leave-start="webms-lightbox--visible"
                x-transition:leave-end="webms-lightbox--hidden"
                @click.self="close()"
                role="dialog"
                aria-modal="true"
            >
                {{-- Close button --}}
                <button
                    class="webms-lightbox__close"
                    type="button"
                    @click="close()"
                    aria-label="{{ __('webms::labels.close') }}"
                >
                    <span class="ph ph-x"></span>
                </button>

                {{-- Counter --}}
                <div
                    class="webms-lightbox__counter"
                    x-text="(current + 1) + ' / ' + images.length"
                ></div>

                {{-- Main image area --}}
                <div class="webms-lightbox__stage">
                    {{-- Prev button --}}
                    <button
                        class="webms-lightbox__nav webms-lightbox__nav--prev"
                        type="button"
                        @click.stop="prev()"
                        x-show="images.length > 1"
                        aria-label="{{ __('webms::labels.previous') }}"
                    >
                        <span class="ph ph-caret-left"></span>
                    </button>

                    <div class="webms-lightbox__image-wrap">
                        <template
                            x-for="(img, idx) in images"
                            :key="idx"
                        >
                            <img
                                class="webms-lightbox__image"
                                :src="img.url"
                                :alt="img.title || ''"
                                x-show="idx === current"
                                x-transition:enter="webms-lightbox__image--enter"
                                x-transition:enter-start="webms-lightbox__image--hidden"
                                x-transition:enter-end="webms-lightbox__image--visible"
                                loading="lazy"
                            />
                        </template>
                    </div>

                    {{-- Next button --}}
                    <button
                        class="webms-lightbox__nav webms-lightbox__nav--next"
                        type="button"
                        @click.stop="next()"
                        x-show="images.length > 1"
                        aria-label="{{ __('webms::labels.next') }}"
                    >
                        <span class="ph ph-caret-right"></span>
                    </button>
                </div>

                {{-- Caption bar --}}
                <div class="webms-lightbox__caption-bar">
                    <p
                        class="webms-lightbox__title"
                        x-text="currentTitle()"
                        x-show="currentTitle()"
                    ></p>
                    <p
                        class="webms-lightbox__desc"
                        x-text="currentCaption()"
                        x-show="currentCaption()"
                    ></p>
                </div>
            </div>
        </div>
    </div>

    <script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
            Alpine.data('cmsAlbumViewer', (images) => ({
                open: false,
                current: 0,
                images,
                init() {
                    this.openFromHash();
                    window.addEventListener('hashchange', () => this.openFromHash());
                },
                // Search results link to #item-{id}: open that image.
                openFromHash() {
                    const match = window.location.hash.match(/^#item-(\d+)$/);
                    if (!match) {
                        return;
                    }
                    const index = this.images.findIndex((image) => image.id === Number(match[1]));
                    if (index >= 0) {
                        this.show(index);
                    }
                },
                show(index) {
                    this.current = index;
                    this.open = true;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.open = false;
                    document.body.style.overflow = '';
                },
                prev() {
                    this.current = (this.current - 1 + this.images.length) % this.images.length;
                },
                next() {
                    this.current = (this.current + 1) % this.images.length;
                },
                // CSP build: no ?. in attributes, so the caption bar reads through these.
                currentTitle() {
                    const image = this.images[this.current];
                    return image ? image.title : '';
                },
                currentCaption() {
                    const image = this.images[this.current];
                    return image ? image.caption : '';
                },
            }));
        };
    document.addEventListener('alpine:init', register);
    if (window.Alpine) {
        register();
    }
    })();
    </script>
@endif
