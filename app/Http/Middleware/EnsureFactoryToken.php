<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Admits only the agent worker, by its bearer token; with no token configured, nobody. */
class EnsureFactoryToken
{
    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) config('factory.token');

        abort_unless($token !== '' && hash_equals($token, (string) $request->bearerToken()), Response::HTTP_UNAUTHORIZED);

        return $next($request);
    }
}
