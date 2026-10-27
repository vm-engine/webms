<?php

declare(strict_types=1);

use VmEngine\WebMS\Http\Controllers\AssetController;

it('serves every whitelisted asset with a long-lived cache', function (string $file) {
    $response = $this->get(route('webms.assets', ['file' => $file]))->assertOk();

    expect($response->headers->get('Cache-Control'))->toContain('max-age=31536000')
        ->and($response->headers->get('Content-Type'))->toMatch('#^(text/(css|javascript)|font/woff2)#');
})->with(AssetController::files());

it('404s for anything outside the whitelist', function (string $path) {
    $this->get('/webms-assets/'.$path)->assertNotFound();
})->with(['composer.json', 'jodit/LICENSE', '..%2Fcomposer.json', 'webms-admin.css.bak', 'jodit/../../composer.json']);

it('builds cache-busted urls', function () {
    expect(AssetController::url('jodit/jodit.min.js'))->toContain('/webms-assets/jodit/jodit.min.js?v=');
});
