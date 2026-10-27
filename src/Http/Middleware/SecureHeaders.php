<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Http\Middleware;

use Closure;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security headers + a nonce-based Content-Security-Policy, ported from
 * vm-engine/synapse. Applied to WebMS routes, or every `web` request when
 * webms.csp.global is on.
 */
class SecureHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // Bound before $next() so views rendered during the request can read
        // csp_nonce() and stamp it onto their inline <script> tags.
        $nonce = base64_encode(random_bytes(16));
        app()->instance('csp.nonce', $nonce);

        // @livewireScripts / @livewireStyles / @vite() default their nonce to
        // Vite::cspNonce(); share ours so their inline tags match the header.
        app(Vite::class)->useCspNonce($nonce);

        $response = $next($request);

        if (! config('webms.csp.enabled', true) || app()->environment('local')) {
            return $response;
        }

        $response->headers->set('Strict-Transport-Security', 'max-age=63072000; includeSubDomains; preload');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=()');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy($nonce));

        return $response;
    }

    /**
     * Extra allowed hosts per directive come from config('webms.csp').
     *
     * script-src drops 'unsafe-eval' only when Livewire runs Alpine's CSP-safe
     * evaluator (livewire.csp_safe); otherwise Alpine expressions need eval.
     * style-src keeps 'unsafe-inline' (deferred hardening, as in Synapse).
     */
    protected function contentSecurityPolicy(string $nonce): string
    {
        $extra = (array) config('webms.csp', []);
        $hosts = fn (string $key): array => array_values(array_filter((array) ($extra[$key] ?? []), 'is_string'));

        $scriptSrc = ["'self'", "'nonce-{$nonce}'"];

        if (! config('livewire.csp_safe', false)) {
            $scriptSrc[] = "'unsafe-eval'";
        }

        $directives = [
            "default-src 'self' data:",
            'script-src '.implode(' ', [...$scriptSrc, ...$hosts('script_src')]),
            'style-src '.implode(' ', ["'self'", "'unsafe-inline'", ...$hosts('style_src')]),
            'img-src '.implode(' ', ["'self'", 'data:', ...$hosts('img_src')]),
            'font-src '.implode(' ', ["'self'", 'data:', ...$hosts('font_src')]),
            'connect-src '.implode(' ', ["'self'", ...$hosts('connect_src')]),
            'frame-src '.implode(' ', ["'self'", ...$hosts('frame_src')]),
            'media-src '.implode(' ', ["'self'", ...$hosts('media_src')]),
            "frame-ancestors 'self'",
            "form-action 'self'",
        ];

        return implode('; ', $directives).';';
    }
}
