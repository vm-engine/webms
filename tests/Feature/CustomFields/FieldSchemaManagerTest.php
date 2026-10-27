<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Services\CmsCustomFieldService;
use VmEngine\WebMS\Support\CmsLocale;
use VmEngine\WebMS\Tests\Fixtures\User;

function cfDevUser(): User
{
    return webmsDevUser();
}

function cfSectionEditor(): User
{
    return webmsUser(['article.section']);
}

it('adds and removes fields and options for devs', function () {
    $section = CmsSection::factory()->create();

    Livewire::actingAs(cfDevUser())
        ->test('webms::admin.section-form', ['id' => $section->id])
        ->call('addField')
        ->assertSet('form.fieldSchema.0.type', 'text')
        ->set('form.fieldSchema.0.type', 'select')
        ->call('addOption', 0)
        ->assertCount('form.fieldSchema.0.options', 1)
        ->call('removeOption', 0, 0)
        ->assertCount('form.fieldSchema.0.options', 0)
        ->call('removeField', 0)
        ->assertCount('form.fieldSchema', 0);
});

it('forbids schema actions for non-devs and hides the card', function () {
    $section = CmsSection::factory()->create();

    Livewire::actingAs(cfSectionEditor())
        ->test('webms::admin.section-form', ['id' => $section->id])
        ->assertDontSee(__('webms::labels.custom_fields_schema'))
        ->call('addField')
        ->assertForbidden();
});

it('shows schema validation errors inside the definitions card', function () {
    $section = CmsSection::factory()->create();

    Livewire::actingAs(cfDevUser())
        ->test('webms::admin.section-form', ['id' => $section->id])
        ->call('addField')
        ->set('form.fieldSchema.0.name', 'Bad Name')
        ->set('form.fieldSchema.0.label', 'X')
        ->call('save')
        ->assertHasErrors(['form.fieldSchema.0.name'])
        ->assertSeeHtml('<p class="form-error">');
});

it('marks fields whose type is locked', function () {
    $section = CmsSection::factory()->create();
    app(CmsCustomFieldService::class)->syncSchema($section, [['name' => 'a', 'label' => 'A', 'type' => 'text']]);
    app(CmsCustomFieldService::class)->saveValues(CmsArticle::factory()->create(['section_id' => $section->id]), ['en' => ['a' => 'x']]);

    Livewire::actingAs(cfDevUser())
        ->test('webms::admin.section-form', ['id' => $section->id])
        ->assertSee(__('webms::labels.field_type_locked'));
});

it('adds value keys for fields defined live so datepickers can entangle them', function () {
    $section = CmsSection::factory()->create();

    $component = Livewire::actingAs(cfDevUser())
        ->test('webms::admin.section-form', ['id' => $section->id])
        ->call('addField')
        ->set('form.fieldSchema.0.name', 'event_date')
        ->set('form.fieldSchema.0.type', 'date')
        ->call('addField')
        ->set('form.fieldSchema.1.name', 'tags')
        ->set('form.fieldSchema.1.type', 'checkboxes');

    foreach (CmsLocale::all() as $locale) {
        $values = $component->get("form.customFieldValues.{$locale}");
        expect($values)->toHaveKey('event_date')->toHaveKey('tags')
            ->and($values['tags'])->toBe([]);
    }
});
