<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->header('Accept-Language');

        if (!in_array($locale, config('app.languages'))) {
            $locale = config('app.default_language');

            $request->headers->set('Accept-Language', $locale);
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
