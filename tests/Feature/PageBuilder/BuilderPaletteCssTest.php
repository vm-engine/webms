<?php

declare(strict_types=1);

use VmEngine\WebMS\Support\CmsBuilderClassPalette;

// The palette ships in webms-frontend.css (no host @source step), so every palette
// class must be compiled into the built bundle. Rebuild with `npm run build:css`.
it('compiles every palette class into the frontend bundle', function () {
    $css = (string) file_get_contents(dirname(__DIR__, 3).'/resources/dist/webms-frontend.css');

    $missing = [];
    foreach (app(CmsBuilderClassPalette::class)->groups() as $group) {
        foreach ($group['classes'] as $class) {
            // Tailwind escapes every non-identifier character in the selector.
            $selector = '.'.preg_replace('/([^a-zA-Z0-9_-])/', '\\\\$1', $class);
            if (! str_contains($css, $selector)) {
                $missing[] = $class;
            }
        }
    }

    expect($missing)->toBe([]);
});

it('sources the palette json in the frontend css entry', function () {
    expect((string) file_get_contents(dirname(__DIR__, 3).'/resources/css/frontend.css'))
        ->toContain('@source "../builder/class-palette.json";');
});

it('keeps FULL_BLEED in the palette', function () {
    expect(json_encode(app(CmsBuilderClassPalette::class)->groups()))->toContain(CmsBuilderClassPalette::FULL_BLEED);
});
