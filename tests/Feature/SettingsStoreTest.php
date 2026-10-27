<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use VmEngine\WebMS\Settings\WebmsSettings;
use VmEngine\WebMS\Support\AnalyticsSettings;

it('stores, reads and forgets settings', function () {
    $settings = app(WebmsSettings::class);

    expect($settings->get('missing', 'fallback'))->toBe('fallback');

    $settings->set(['analytics' => '{"a":1}', 'other' => 'x']);

    expect($settings->get('analytics'))->toBe('{"a":1}')
        ->and(app(WebmsSettings::class)->get('other'))->toBe('x');

    $settings->forget('other');

    expect($settings->get('other'))->toBeNull()
        ->and(DB::table('webms_settings')->count())->toBe(1);
});

it('keeps the google service account key encrypted at rest', function () {
    $json = json_encode([
        'type' => 'service_account',
        'client_email' => 'robot@example.iam.gserviceaccount.com',
        'private_key' => "-----BEGIN PRIVATE KEY-----\nabc\n-----END PRIVATE KEY-----\n",
    ], JSON_THROW_ON_ERROR);

    AnalyticsSettings::saveServiceAccount($json);

    $raw = (string) DB::table('webms_settings')->where('key', 'analytics_key')->value('value');

    expect($raw)->not->toBe('')
        ->and($raw)->not->toContain('robot@example')
        ->and(AnalyticsSettings::serviceAccount()['client_email'] ?? null)->toBe('robot@example.iam.gserviceaccount.com');
});
