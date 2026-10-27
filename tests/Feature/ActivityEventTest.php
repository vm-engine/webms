<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Event;
use VmEngine\WebMS\Events\WebmsActivity;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Services\CmsActivityLogger;

it('dispatches WebmsActivity for user writes', function () {
    Event::fake([WebmsActivity::class]);
    $user = webmsUser();
    $this->actingAs($user);
    $page = CmsPage::factory()->create();

    app(CmsActivityLogger::class)->logCreate('page', $page, ['title' => $page->title]);

    Event::assertDispatched(WebmsActivity::class, fn (WebmsActivity $event): bool => $event->userId === $user->id
        && $event->action === 'webms.page.'.$page->id.'.create'
        && $event->subject === 'page.'.$page->id);
});

it('stays silent without a user', function () {
    Event::fake([WebmsActivity::class]);

    app(CmsActivityLogger::class)->logDelete('page', CmsPage::factory()->create());

    Event::assertNotDispatched(WebmsActivity::class);
});
