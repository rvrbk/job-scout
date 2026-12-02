<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends www.example.com to example.com with a permanent redirect, so search engines see one hostname.
 */
class RedirectWwwToApex
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        if (str_starts_with($host, 'www.')) {
            return redirect()->to($request->getScheme().'://'.substr($host, 4).$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
