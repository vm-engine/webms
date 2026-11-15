<div
    class="webms-builder-canvas [html:has(&)]:overflow-x-clip [body:has(&)]:overflow-x-clip"
    x-data="cmsBuilderCanvas"
    @webms-builder-changed.window="changed"
>
    @include($this->template['view'], [
        'layout' => $this->page->layout_draft ?? [],
        'regions' => $this->template['regions'],
        'editing' => !$preview,
    ])
</div>
