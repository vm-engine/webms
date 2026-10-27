<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Support\AnalyticsSettings;
use VmEngine\WebMS\Tests\Fixtures\User;

function makeCmsSettingsUser(bool $canUpdate): User
{
    return webmsUser([], array_values(array_filter([
        'webms.settings.read',
        $canUpdate ? 'webms.settings.update' : null,
    ])));
}

it('renders the settings page for users with read access', function () {
    $this->actingAs(makeCmsSettingsUser(canUpdate: false))
        ->get(route('webms.admin.settings'))
        ->assertOk()
        ->assertSee(__('webms::labels.analytics_tracking_section'))
        // breadcrumbs partial binds x-text="pageName" from the root x-data
        ->assertSee('x-data="{ pageName: \''.__('webms::labels.settings').'\' }"', false);
});

it('forbids users without settings access', function () {
    $this->actingAs(webmsUser())
        ->get(route('webms.admin.settings'))
        ->assertForbidden();
});

it('saves the analytics settings', function () {
    Livewire::actingAs(makeCmsSettingsUser(canUpdate: true))
        ->test('webms::admin.settings')
        ->set('measurementId', 'G-ABC123')
        ->call('save')
        ->assertHasNoErrors();

    expect(AnalyticsSettings::all()['measurement_id'])->toBe('G-ABC123');
});

it('does not save without update permission', function () {
    Livewire::actingAs(makeCmsSettingsUser(canUpdate: false))
        ->test('webms::admin.settings')
        ->set('measurementId', 'G-ABC123')
        ->call('save');

    expect(AnalyticsSettings::all()['measurement_id'])->toBe('');
});
