{{-- Page builder template "full": receives $layout, $regions (key => label) and $editing. --}}
<div class="webms-builder webms-builder--full space-y-8">
    <x-webms::builder.region
        name="hero"
        :$layout
        :$regions
        :$editing
    />
    <x-webms::builder.region
        name="main"
        :$layout
        :$regions
        :$editing
    />
</div>
