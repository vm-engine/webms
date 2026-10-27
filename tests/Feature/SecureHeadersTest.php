<?php

declare(strict_types=1);

use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use VmEngine\WebMS\Facades\Routes;
use VmEngine\WebMS\WebMSServiceProvider;

beforeEach(function () {
    $fixtures = __DIR__.'/../Fixtures/views';
    app('view')->addNamespace('webms-test', $fixtures);
    Livewire\Livewire::addNamespace('webms-test', viewPath: $fixtures.'/livewire');
    Routes::register('csp-page', 'webms-test::probe');
});

function cspOf(TestResponse $response): string
{
    return (string) $response->headers->get('Content-Security-Policy');
}

it('sends a nonce-based CSP on WebMS public pages, shared with Vite and csp_nonce()', function () {
    $response = $this->get('/csp-page')->assertOk();
    $nonce = csp_nonce();

    expect($nonce)->not->toBe('')
        ->and(cspOf($response))->toContain("script-src 'self' 'nonce-{$nonce}'")
        ->and(cspOf($response))->toContain("frame-ancestors 'self'")
        ->and(app(Vite::class)->cspNonce())->toBe($nonce)
        ->and($response->headers->get('X-Content-Type-Options'))->toBe('nosniff');
});

it('allows unsafe-eval only while Livewire is not in csp_safe mode', function () {
    config()->set('livewire.csp_safe', false);
    expect(cspOf($this->get('/csp-page')))->toContain("'unsafe-eval'");

    config()->set('livewire.csp_safe', true);
    expect(cspOf($this->get('/csp-page')))->not->toContain("'unsafe-eval'");
});

it('adds configured extra hosts per directive', function () {
    config()->set('webms.csp.img_src', ['https://cdn.example.com']);
    config()->set('webms.csp.frame_src', ['https://www.youtube.com']);

    expect(cspOf($this->get('/csp-page')))
        ->toContain("img-src 'self' data: https://cdn.example.com")
        ->toContain("frame-src 'self' https://www.youtube.com");
});

it('leaves host routes alone unless the CSP is global', function () {
    Route::get('/host-page', fn () => 'host')->middleware('web');

    expect($this->get('/host-page')->headers->has('Content-Security-Policy'))->toBeFalse();

    config()->set('webms.csp.global', true);
    (fn () => $this->registerSecurityHeaders())->call(app()->getProvider(WebMSServiceProvider::class));

    expect($this->get('/host-page')->headers->has('Content-Security-Policy'))->toBeTrue();
});

it('skips the headers in the local environment', function () {
    app()->detectEnvironment(fn (): string => 'local');

    expect($this->get('/csp-page')->headers->has('Content-Security-Policy'))->toBeFalse();
});

it('can be switched off', function () {
    config()->set('webms.csp.enabled', false);

    expect($this->get('/csp-page')->headers->has('Content-Security-Policy'))->toBeFalse();
});
