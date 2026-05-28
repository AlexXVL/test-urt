<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;

final class ToJson
{
    public function handle($request, Closure $next)
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
