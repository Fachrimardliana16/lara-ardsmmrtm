<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectTrailingSlash
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();

        if (
            in_array($request->method(), ['GET', 'HEAD'], true)
            && $path !== '/'
            && str_ends_with($path, '/')
            && !$request->is('api/*', 'v1/*', 'up')
        ) {
            $target = rtrim($path, '/');
            if ($request->getQueryString()) {
                $target .= '?' . $request->getQueryString();
            }
            return redirect()->to($target, 301);
        }

        return $next($request);
    }
}
