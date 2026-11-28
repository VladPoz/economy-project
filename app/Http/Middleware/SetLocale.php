<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['kk', 'ru', 'en'];

    public const DEFAULT = 'kk';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie('locale');

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = $request->user()?->locale;
        }

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = self::DEFAULT;
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        $response = $next($request);

        if (! $request->hasCookie('locale') && ! $this->hasLocaleCookie($response)) {
            $response->headers->setCookie(cookie()->forever('locale', $locale));
        }

        return $response;
    }

    private function hasLocaleCookie(Response $response): bool
    {
        foreach ($response->headers->getCookies() as $cookie) {
            if ($cookie->getName() === 'locale') {
                return true;
            }
        }

        return false;
    }
}
