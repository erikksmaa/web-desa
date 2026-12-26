<?php

namespace App\Http\Middleware;

use App\Support\VisitorCounter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CountVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && ! $request->expectsJson()) {
            VisitorCounter::record($request);
        }

        return $next($request);
    }
}
