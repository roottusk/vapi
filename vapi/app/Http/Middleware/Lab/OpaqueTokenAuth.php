<?php

namespace App\Http\Middleware\Lab;

use Closure;
use Illuminate\Http\Request;

/**
 * API2-style opaque bearer token in Authorization-Token.
 * Intentionally does not bind the token to a single subject for data access
 * (broken auth / excessive exposure teaching point lives in the controller).
 *
 * Usage: middleware('lab.token:App\\Models\\API2Users,token')
 */
class OpaqueTokenAuth
{
    use RejectUnless;

    public function handle(Request $request, Closure $next, string $modelClass, string $column = 'token')
    {
        $token = $request->header('Authorization-Token');
        if ($token === null || $token === '') {
            return $this->reject('authHeaderNotSet', 403);
        }

        $user = $modelClass::where($column, $token)->first();
        if (!$user) {
            return $this->reject('InvalidToken', 401);
        }

        $request->attributes->set('lab.user', $user);
        $request->attributes->set('lab.auth', 'opaque-token');

        return $next($request);
    }
}
