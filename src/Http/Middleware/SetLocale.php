<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use VmEngine\WebMS\Facades\Routes;

/**
 * Sets the app locale from an enabled locale URL prefix.
 *
 * Registered as Livewire persistent middleware so /livewire/update requests
 * re-apply the locale of the page the component was rendered on.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        [$locale] = Routes::splitLocale($request->path());

        if ($locale !== null) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
