<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIndexPhp
{
    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->getMethod(), ['GET', 'HEAD'], true)
            && preg_match('~^/index\.php/?(\?.*)?$~D', $request->getRequestUri(), $matches) === 1) {
            return new RedirectResponse('/'.($matches[1] ?? ''), 301);
        }

        return $next($request);
    }
}
