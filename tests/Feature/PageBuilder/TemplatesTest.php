<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Support\CmsBuilderTemplates;
use VmEngine\WebMS\Support\CmsWidgetRegistry;

it('offers the package templates with their regions', function () {
    $templates = app(CmsBuilderTemplates::class)->all();

    expect($templates)->toHaveKeys(['full', 'sidebar-right'])
        ->and(array_keys($templates['sidebar-right']['regions']))->toBe(['hero', 'main', 'sidebar', 'footer-top']);
});

it('merges valid theme templates and skips broken ones', function () {
    $templates = (new CmsBuilderTemplates)->merge([
        'landing' => ['name' => 'Landing', 'view' => 'webms::builder.templates.full', 'regions' => ['hero' => 'Hero']],
        'broken' => ['name' => 'Broken', 'view' => 'theme::missing', 'regions' => ['main' => 'Main']],
        'empty' => ['name' => 'Empty', 'view' => 'webms::builder.templates.full', 'regions' => []],
    ]);

    expect($templates)->toHaveKey('landing')->not->toHaveKeys(['broken', 'empty']);
});

it('reads extra templates from config, replacing a package template with the same key', function () {
    config(['webms.builder.templates' => [
        'landing' => ['name' => 'Landing', 'view' => 'webms::builder.templates.full', 'regions' => ['hero' => 'Hero']],
        'full' => ['name' => 'Wide', 'view' => 'webms::builder.templates.sidebar-right', 'regions' => ['main' => 'Main']],
    ]]);

    $templates = app(CmsBuilderTemplates::class)->all();

    expect($templates)->toHaveKeys(['landing', 'full', 'sidebar-right'])
        ->and($templates['full']['name'])->toBe('Wide')
        ->and(array_keys($templates['full']['regions']))->toBe(['main']);
});

it('falls back to the full template for an unknown key', function () {
    expect(app(CmsBuilderTemplates::class)->find('gone')['view'])->toBe('webms::builder.templates.full');
});

it('renders a region publicly with palette classes and skips empty regions', function () {
    CmsArticle::factory()->create();
    $layout = ['regions' => [
        'main' => ['class' => ['py-8', 'evil'], 'custom_class' => 'main-band', 'widgets' => [
            ['id' => 'w1', 'type' => 'articles', 'props' => [], 'class' => ['shadow-md'], 'custom_class' => 'news-feed md:flex'],
        ]],
        'hero' => ['class' => [], 'widgets' => []],
    ]];

    $main = Blade::render('<x-webms::builder.region name="main" :layout="$layout" />', ['layout' => $layout]);
    $hero = Blade::render('<x-webms::builder.region name="hero" :layout="$layout" />', ['layout' => $layout]);

    expect($main)->toContain('webms-builder-region--main')->toContain('py-8')->toContain('shadow-md')->toContain('main-band')->toContain('news-feed')
        ->not->toContain('evil')->not->toContain('md:flex')
        ->and(trim($hero))->toBe('');
});

it('renders edit chrome with sort hooks and an error card for failing widgets', function () {
    app(CmsWidgetRegistry::class)->register('broken', ['label' => 'Broken', 'icon' => 'ph ph-x', 'component' => 'webms::does-not-exist', 'props' => []]);
    $layout = ['regions' => ['main' => ['class' => [], 'widgets' => [
        ['id' => 'w9', 'type' => 'broken', 'props' => [], 'class' => []],
    ]]]];

    $html = Blade::render('<x-webms::builder.region name="main" :layout="$layout" :editing="true" />', ['layout' => $layout]);

    expect($html)->toContain('wire:sort="moveWidget"')
        ->toContain('wire:sort:group-id="main"')
        ->toContain('wire:sort:item="w9"')
        ->toContain(__('webms::builder.widget_failed'))
        // Removing asks the shell to confirm first; the canvas never removes directly.
        ->toMatch('/data-widget="w9"\s+data-label="Broken"[^>]*@click="remove"/')
        ->not->toContain('removeWidget');
});

it('keeps an unconfigured widget grabbable on the canvas and hides it publicly', function () {
    $layout = ['regions' => ['sidebar' => ['class' => [], 'widgets' => [
        ['id' => 'g1', 'type' => 'gallery', 'props' => ['album' => ''], 'class' => []],
    ]]]];

    $editing = Blade::render('<x-webms::builder.region name="sidebar" :layout="$layout" :editing="true" />', ['layout' => $layout]);
    $public = Blade::render('<x-webms::builder.region name="sidebar" :layout="$layout" />', ['layout' => $layout]);

    expect($editing)->toContain(__('webms::builder.widget_empty'))
        ->and(trim($public))->toBe('');
});

it('prints a widget heading above the widget only when it is switched on', function () {
    CmsArticle::factory()->create();
    $layout = fn (bool $show): array => ['regions' => ['main' => ['class' => [], 'widgets' => [
        ['id' => 'w1', 'type' => 'articles', 'props' => [], 'class' => [], 'heading' => 'Latest <news>', 'show_heading' => $show],
    ]]]];

    $shown = Blade::render('<x-webms::builder.region name="main" :layout="$layout" />', ['layout' => $layout(true)]);
    $hidden = Blade::render('<x-webms::builder.region name="main" :layout="$layout" />', ['layout' => $layout(false)]);

    expect($shown)->toMatch('/<h2 class="webms-widget__heading webms-builder-widget__heading">\s*Latest &lt;news&gt;\s*<\/h2>/')
        ->and($hidden)->not->toContain('webms-builder-widget__heading');
});
