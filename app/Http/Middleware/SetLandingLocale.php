<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The language of a public page is part of its URL, so take it from the route.
 */
class SetLandingLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->route()->defaults['locale']);

        return $next($request);
    }
}
