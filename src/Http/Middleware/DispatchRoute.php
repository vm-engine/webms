<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Livewire\Mechanisms\HandleRouting\LivewirePageController;
use Symfony\Component\HttpFoundation\Response;
use VmEngine\WebMS\Facades\Routes;
use VmEngine\WebMS\Support\Robots;

/**
 * Turns the catch-all route into the handler registered for the request path
 * (a Livewire page component, a view or a controller). Ported from
 * vm-engine/synapps-fallback's FallbackRoutingMiddleware.
 */
class DispatchRoute
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = ltrim($request->path(), '/');
        [$locale, $slug] = Routes::splitLocale($path);

        // A bare locale prefix ("/id") is the site home in that language:
        // run whatever route serves "/" (SetLocale already set the locale).
        if ($locale !== null && $slug === '') {
            $home = $this->homeRoute();

            abort_if($home === null, 404);

            $route = $request->route();

            if ($route instanceof Route) {
                // Take over the home route's action and its defaults (Route::view()
                // and Route::redirect() keep their arguments there), dropping the
                // catch-all's own {fallbackPlaceholder}.
                $route->setAction($home->getAction());

                foreach (array_keys($route->parameters()) as $name) {
                    $route->forgetParameter($name);
                }

                foreach ($home->defaults as $name => $value) {
                    $route->setParameter($name, $value);
                }
            }

            return $next($request);
        }

        $target = Routes::resolve($slug);

        abort_if($target === null, 404);

        $defaultLocale = (string) config('app.locale');

        // Only redirect when the default locale is itself enabled; otherwise the
        // target would 404 and take every page down with it.
        if ($locale === null
            && Routes::isMultiLanguage()
            && ! $this->isAdminPath($path)
            && in_array($defaultLocale, (array) config('webms.locales', []), true)
        ) {
            $query = $request->getQueryString();

            return redirect()->to(Routes::url($slug, $defaultLocale).($query ? '?'.$query : ''), 301);
        }

        /** @var Route $route */
        $route = $request->route();
        $action = $route->getAction();
        $handler = $target['handler'];

        if ($target['handler_type'] === 'view') {
            /** @var view-string $handler */
            $params = $target['params'];
            $action['uses'] = fn () => view($handler, $params);
        } elseif ($target['handler_type'] === 'livewire') {
            // Mirror Route::livewire(): delegate to LivewirePageController and name the
            // component in livewire_component. "@__invoke" lets Str::parseCallback()
            // resolve the method (Route::get() adds it via RouteAction::makeInvokable()).
            $action['uses'] = LivewirePageController::class.'@__invoke';
            $action['controller'] = LivewirePageController::class.'@__invoke';
            $action['livewire_component'] = $handler;
        } else {
            $action['uses'] = $handler;
            $action['controller'] = $handler;
        }

        $route->setAction($action);

        foreach ($target['params'] as $key => $value) {
            $route->setParameter($key, $value);
        }

        $response = $next($request);

        if ($robots = Robots::of($request)) {
            $response->headers->set('X-Robots-Tag', implode(', ', $robots));
        }

        return $response;
    }

    /**
     * The first GET route serving "/", skipping the catch-all (whose ".*" matches "/").
     */
    private function homeRoute(): ?Route
    {
        $home = Request::create('/', 'GET');

        foreach (app('router')->getRoutes()->get('GET') as $route) {
            if ($route->getName() !== 'webms.dispatch' && $route->matches($home)) {
                return $route;
            }
        }

        return null;
    }

    /**
     * Admin paths are never locale-prefixed.
     */
    private function isAdminPath(string $path): bool
    {
        $prefix = trim((string) config('webms.admin.prefix', 'admin/cms'), '/');

        return $prefix !== '' && ($path === $prefix || str_starts_with($path, $prefix.'/'));
    }
}
