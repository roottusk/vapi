<?php

namespace App\Http\Middleware\Lab;

use Closure;
use Illuminate\Http\Request;

/**
 * API8: Authorization-Token carries authkey issued after (injectable) login.
 */
class AuthKeyHeaderAuth
{
    use RejectUnless;

    public function handle(Request $request, Closure $next, string $modelClass, string $column = 'authkey')
    {
        $key = $request->header('Authorization-Token');
        if ($key === null || $key === '') {
            return $this->reject('authHeaderNotSet', 403);
        }

        $user = $modelClass::where($column, $key)->first();
        if (!$user) {
            return $this->reject('InvalidToken', 401);
        }

        $request->attributes->set('lab.user', $user);
        $request->attributes->set('lab.auth', 'authkey-header');

        return $next($request);
    }
}
