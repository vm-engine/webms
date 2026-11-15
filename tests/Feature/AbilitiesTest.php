<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use VmEngine\WebMS\Models\CmsTag;
use VmEngine\WebMS\Support\Abilities;

it('checks any of several pipe-separated abilities', function () {
    $this->actingAs(webmsUser(['menu']));

    expect(Abilities::any('webms.page.read|webms.menu.update'))->toBeTrue()
        ->and(Abilities::any('webms.page.read|webms.tag.read'))->toBeFalse();
});

it('treats a .any suffix as any ability under that prefix', function () {
    $user = webmsUser([], ['webms.gallery.banner.read']);

    expect(Abilities::any('webms.gallery.any', $user))->toBeTrue()
        ->and(Abilities::any('webms.download.any', $user))->toBeFalse()
        ->and(Abilities::any('webms.any', $user))->toBeTrue();
});

it('is false for guests', function () {
    expect(Abilities::any('webms.page.read'))->toBeFalse();
});

it('lists every ability the admin uses', function () {
    expect(Abilities::ALL)->toContain('webms.access', 'webms.access.bypass', 'webms.page.publish.update', 'webms.search_term.delete', 'webms.access.update');
});

it('provides the @webmsCan blade directive', function () {
    $this->actingAs(webmsUser(['tag']));

    expect(Blade::render("@webmsCan('webms.tag.create|webms.page.create') yes @endwebmsCan"))->toContain('yes')
        ->and(Blade::render("@webmsCan('webms.page.create') yes @endwebmsCan"))->not->toContain('yes');
});

it('round-trips delete tokens for the current session only', function () {
    $tag = CmsTag::factory()->create();
    $token = $tag->delete_token;

    expect(CmsTag::validateDeleteToken($token))->toBe((string) $tag->id)
        ->and(CmsTag::validateDeleteToken($token.'x'))->toBeFalse();

    session()->flush();

    expect(CmsTag::validateDeleteToken($token))->toBeFalse();
});

it('defines the page builder abilities', function () {
    expect(Abilities::ALL)->toContain(
        'webms.builder.create', 'webms.builder.read', 'webms.builder.update', 'webms.builder.delete',
        'webms.builder.publish.read', 'webms.builder.publish.update',
    );
});
