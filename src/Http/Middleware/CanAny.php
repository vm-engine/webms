<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use VmEngine\WebMS\Support\Abilities;

/**
 * Route middleware "webms.can:a,b": the user needs ANY of the listed abilities
 * (each may use the ".any" suffix). Persistent for Livewire, so the check runs
 * again on every component update request.
 */
class CanAny
{
    public function handle(Request $request, Closure $next, string ...$abilities): Response
    {
        abort_unless(Abilities::any(implode('|', $abilities)), 403);

        return $next($request);
    }
}
