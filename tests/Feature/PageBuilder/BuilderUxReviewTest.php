<?php

declare(strict_types=1);

use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Models\CmsTag;
use VmEngine\WebMS\Services\CmsBuilderPageService;
use VmEngine\WebMS\Services\CmsSitemapService;
use VmEngine\WebMS\Support\CmsUrl;

beforeEach(function () {
    $this->user = webmsUser(['builder'], ['webms.builder.publish.update']);
    $this->service = app(CmsBuilderPageService::class);
    $this->page = $this->service->create(['title' => 'Home', 'slug' => 'home', 'template' => 'full']);
});

function builderEditor(): Testable
{
    return Livewire::actingAs(test()->user)->test('webms::admin.builder-editor', ['id' => test()->page->id]);
}

it('names the publish button after what it does to the live page', function () {
    $this->service->publish($this->page);

    builderEditor()
        ->assertDontSee(__('webms::builder.publish_changes'))
        ->assertSeeHtml('data-publish-idle');

    $this->service->addWidget($this->page, 'main', 'articles');

    builderEditor()
        ->assertSee(__('webms::builder.publish_changes'))
        ->assertDontSeeHtml('data-publish-idle');
});

it('warns before publishing a layout with no widgets', function () {
    builderEditor()->assertSeeHtml('wire:confirm="'.e(__('webms::builder.publish_empty_confirm')).'"');

    $this->service->addWidget($this->page, 'main', 'articles');

    builderEditor()->assertDontSeeHtml('wire:confirm=');
});

it('hides a published page without widgets from visitors and the sitemap', function () {
    $this->service->publish($this->page);

    $this->get(CmsUrl::to($this->page))->assertNotFound();
    expect(app(CmsSitemapService::class)->generate())->not->toContain('/home<');

    $this->service->addWidget($this->page, 'main', 'articles');
    $this->service->publish($this->page);

    $this->get(CmsUrl::to($this->page))->assertOk();
    expect(app(CmsSitemapService::class)->generate())->toContain('/home<');
});

it('does not apply a widget until its required choice is made', function () {
    $id = $this->service->addWidget($this->page, 'main', 'gallery');

    builderEditor()
        ->call('selectWidget', $id)
        ->call('saveWidget')
        ->assertHasErrors('widgetProps.album')
        ->assertNotDispatched('modal-close', name: 'builder-settings')
        ->set('widgetProps.album', 'trip')
        ->call('saveWidget')
        ->assertHasNoErrors()
        ->assertDispatched('modal-close', name: 'builder-settings');
});

it('picks tags from the list and stores their slugs', function () {
    CmsTag::factory()->create(['name' => 'Safety', 'slug' => 'safety']);
    $id = $this->service->addWidget($this->page, 'main', 'tag-articles');

    expect($this->service->sourceOptions('tags'))->toBe([['value' => 'safety', 'label' => 'Safety']]);

    builderEditor()
        ->call('selectWidget', $id)
        ->assertSet('widgetProps.tags', [])
        ->set('widgetProps.tags', ['safety', 'news'])
        ->call('saveWidget')
        ->call('selectWidget', $id)
        ->assertSet('widgetProps.tags', ['safety', 'news']);

    expect($this->page->fresh()->layout_draft['regions']['main']['widgets'][0]['props']['tags'])->toBe('safety,news');
});

it('offers only the categories of the chosen section', function () {
    $news = CmsSection::factory()->create(['slug' => 'news']);
    $blog = CmsSection::factory()->create(['slug' => 'blog']);
    CmsCategory::factory()->create(['section_id' => $news->id, 'slug' => 'ops']);
    CmsCategory::factory()->create(['section_id' => $blog->id, 'slug' => 'misc']);

    expect(array_column($this->service->sourceOptions('categories', 'news'), 'value'))->toBe(['ops']);

    $id = $this->service->addWidget($this->page, 'main', 'category-articles');

    builderEditor()
        ->call('selectWidget', $id)
        ->set('widgetProps.category', 'ops')
        ->set('widgetProps.section', 'blog')
        ->assertSet('widgetProps.category', '');
});

it('keeps the custom class field for developers', function () {
    $id = $this->service->addWidget($this->page, 'main', 'articles');

    builderEditor()->call('selectWidget', $id)->assertDontSeeHtml('id="builder-custom-class"');

    $this->user = webmsUser(['builder'], ['webms.access.bypass']);

    builderEditor()->call('selectWidget', $id)->assertSeeHtml('id="builder-custom-class"');
});
