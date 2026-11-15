{{-- Page builder template "sidebar-right": receives $layout, $regions (key => label) and $editing. --}}
<div class="webms-builder webms-builder--sidebar-right space-y-8">
    <x-webms::builder.region
        name="hero"
        :$layout
        :$regions
        :$editing
    />
    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-webms::builder.region
                name="main"
                :$layout
                :$regions
                :$editing
            />
        </div>
        <aside>
            <x-webms::builder.region
                name="sidebar"
                :$layout
                :$regions
                :$editing
            />
        </aside>
    </div>
    <x-webms::builder.region
        name="footer-top"
        :$layout
        :$regions
        :$editing
    />
</div>
