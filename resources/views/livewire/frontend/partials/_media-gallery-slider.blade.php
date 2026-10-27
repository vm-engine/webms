<div
    class="webms-banner-slider webms-media-gallery webms-media-gallery--slider"
    style="--slider-height: 28rem"
    x-data="cmsBannerSlider({{ json_encode($slides) }}, false, 5000, {{ json_encode(__('webms::labels.go_to_slide')) }})"
>
    <div class="webms-banner-slider__track">
        <template
            x-for="(slide, idx) in slides"
            :key="idx"
        >
            <div
                class="webms-banner-slider__slide"
                x-show="idx === current"
                x-transition:enter="webms-banner-slider__slide--enter"
                x-transition:enter-start="webms-banner-slider__slide--hidden"
                x-transition:enter-end="webms-banner-slider__slide--visible"
                x-transition:leave="webms-banner-slider__slide--enter"
                x-transition:leave-start="webms-banner-slider__slide--visible"
                x-transition:leave-end="webms-banner-slider__slide--hidden"
            >
                <img
                    class="webms-banner-slider__image"
                    :src="slide.url"
                    :alt="slide.alt"
                    loading="lazy"
                />
                <div
                    class="webms-banner-slider__caption"
                    x-show="slide.caption"
                >
                    <p
                        class="webms-banner-slider__caption-text"
                        x-text="slide.caption"
                    ></p>
                </div>
            </div>
        </template>
    </div>

    <button
        class="webms-banner-slider__control webms-banner-slider__control--prev"
        type="button"
        @click="prev()"
        x-show="slides.length > 1"
        aria-label="{{ __('webms::labels.previous') }}"
    >
        <span class="ph ph-caret-left"></span>
    </button>
    <button
        class="webms-banner-slider__control webms-banner-slider__control--next"
        type="button"
        @click="next()"
        x-show="slides.length > 1"
        aria-label="{{ __('webms::labels.next') }}"
    >
        <span class="ph ph-caret-right"></span>
    </button>

    <div
        class="webms-banner-slider__indicators"
        x-show="slides.length > 1"
    >
        <template
            x-for="(slide, idx) in slides"
            :key="idx"
        >
            <button
                class="webms-banner-slider__dot"
                :class="{ 'webms-banner-slider__dot--active': idx === current }"
                type="button"
                @click="go(idx)"
                :aria-label="dotLabel(idx)"
            ></button>
        </template>
    </div>
</div>
@once
    @include('webms::components.widget.banner-slider._script')
@endonce
