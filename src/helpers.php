<?php

declare(strict_types=1);

if (! function_exists('csp_nonce')) {
    /**
     * The per-request Content-Security-Policy nonce, bound by the SecureHeaders
     * middleware. Use on inline tags: <script nonce="{{ csp_nonce() }}">.
     */
    function csp_nonce(): string
    {
        return app()->bound('csp.nonce') ? (string) app('csp.nonce') : '';
    }
}
