<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use VmEngine\WebMS\Facades\Routes;

/**
 * With multi-language on, the bare root ("/") redirects to the default-locale
 * home ("/en"), which DispatchRoute serves through the "/" route.
 *
 * Pushed onto the `web` group; acts only on GET/HEAD "/". A 302 (not 301) so
 * browsers don't cache a root redirect that would break if multi-language is
 * turned off again.
 */
class RedirectRootToDefaultLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $defaultLocale = (string) config('app.locale');

        if ($request->path() === '/'
            && $request->isMethodSafe()
            && Routes::isMultiLanguage()
            && in_array($defaultLocale, (array) config('webms.locales', []), true)
        ) {
            $query = $request->getQueryString();

            return redirect()->to(Routes::url('', $defaultLocale).($query ? '?'.$query : ''), 302);
        }

        return $next($request);
    }
}
