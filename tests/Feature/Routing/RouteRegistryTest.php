<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use VmEngine\WebMS\Facades\Routes;
use VmEngine\WebMS\Models\WebmsRoute;

beforeEach(function () {
    $fixtures = dirname(__DIR__, 2).'/Fixtures/views';
    app('view')->addNamespace('webms-test', $fixtures);
    Livewire::addNamespace('webms-test', viewPath: $fixtures.'/livewire');
});

describe('registry', function () {
    it('upserts a route and clears its cached lookup', function () {
        Routes::register('about', 'webms-test::probe', ['page_id' => 1]);
        expect(Routes::resolve('about')['params'])->toBe(['page_id' => 1]);

        Routes::register('about', 'webms-test::probe', ['page_id' => 2]);

        expect(WebmsRoute::where('slug', 'about')->count())->toBe(1)
            ->and(Routes::resolve('about')['params'])->toBe(['page_id' => 2]);
    });

    it('forgets routes and reports whether anything was deleted', function () {
        Routes::register('gone', 'webms-test::probe');

        expect(Routes::forget('gone'))->toBeTrue()
            ->and(Routes::forget('gone'))->toBeFalse()
            ->and(Routes::exists('gone'))->toBeFalse()
            ->and(Cache::has('webms:route:gone'))->toBeFalse();
    });

    it('registers many routes at once', function () {
        Routes::registerMany([
            ['slug' => 'a', 'handler' => 'webms-test::probe'],
            ['slug' => 'b', 'handler' => 'webms-test::probe', 'params' => ['page_id' => 9]],
        ]);

        expect(WebmsRoute::pluck('slug')->sort()->values()->all())->toBe(['a', 'b', 'search']); // 'search' comes from the migrations
    });

    it('splits a leading enabled locale only when multi-language is on', function () {
        config()->set('webms.locales', ['en', 'id']);

        expect(Routes::splitLocale('/en/about'))->toBe([null, 'en/about']);

        config()->set('webms.multi_language', true);

        expect(Routes::splitLocale('/en/about'))->toBe(['en', 'about'])
            ->and(Routes::splitLocale('fr/about'))->toBe([null, 'fr/about'])
            ->and(Routes::splitLocale('id'))->toBe(['id', '']);
    });

    it('builds locale-prefixed urls when multi-language is on', function () {
        expect(Routes::url('about'))->toBe(url('about'));

        config()->set(['webms.multi_language' => true, 'webms.locales' => ['en', 'id']]);
        app()->setLocale('id');

        expect(Routes::url('/about/'))->toBe(url('id/about'))
            ->and(Routes::url('about', 'en'))->toBe(url('en/about'));
    });
});

describe('dispatch', function () {
    it('renders the registered livewire handler with its params', function () {
        Routes::register('about-us', 'webms-test::probe', ['page_id' => 7]);

        $this->get('/about-us')->assertOk()->assertSee('probe page 7');
    });

    it('404s unknown paths', function () {
        $this->get('/nope')->assertNotFound();
    });

    it('lets host routes win over the catch-all', function () {
        Route::get('/host-page', fn () => 'host wins');
        Routes::register('host-page', 'webms-test::probe');

        $this->get('/host-page')->assertOk()->assertSee('host wins');
    });
});

describe('multi-language', function () {
    beforeEach(fn () => config()->set(['webms.multi_language' => true, 'webms.locales' => ['en', 'id'], 'app.locale' => 'en']));

    it('serves a locale-prefixed path in that locale', function () {
        Routes::register('about', 'webms-test::probe', ['page_id' => 3]);

        $this->get('/id/about')->assertOk()->assertSee('probe page 3 locale id');
    });

    it('redirects an unprefixed path to the default locale', function () {
        Routes::register('about', 'webms-test::probe');

        $this->get('/about?x=1')->assertRedirect(url('en/about').'?x=1')->assertStatus(301);
    });

    it('redirects the root to the default-locale home', function () {
        Route::get('/', fn () => 'home')->middleware('web');

        $this->get('/')->assertRedirect(url('en'))->assertStatus(302);
        $this->get('/id')->assertOk()->assertSee('home');
    });

    it('serves a Route::view() home under a locale prefix', function () {
        // Route::view() keeps its view and data in the route defaults, not the action.
        Route::view('/', 'webms-test::layout', ['slot' => 'view home'])->middleware('web');

        $this->get('/id')->assertOk()->assertSee('view home');
    });

    it('never locale-redirects admin paths', function () {
        Routes::register('admin/cms/thing', 'webms-test::probe');

        $this->get('/admin/cms/thing')->assertOk();
    });
});
