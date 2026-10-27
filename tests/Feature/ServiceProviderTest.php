<?php

declare(strict_types=1);

it('merges the package config', function () {
    expect(config('webms.locales'))->toBeArray()
        ->and(config('webms.principals'))->toBe('users')
        ->and(config('webms.admin.prefix'))->toBe('admin/cms');
});
