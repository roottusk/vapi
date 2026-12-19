<?php

namespace App\Http\Middleware\Lab;

use App\CustomClasses\CustomHeaderAuth;
use Closure;
use Illuminate\Http\Request;

/**
 * Intentionally simple credential header auth for lab challenges.
 * Header: Authorization-Token: base64(username:password)
 *
 * Usage: middleware('lab.basic:App\\Models\\API1Users')
 * Optional 2nd param "owned" requires route {id} to match the user id (API5 object read).
 */
class BasicHeaderAuth
{
    use RejectUnless;

    public function handle(Request $request, Closure $next, string $modelClass, string $mode = 'any')
    {
        $header = $request->header('Authorization-Token');
        if ($header === null || $header === '') {
            return $this->reject('authHeaderNotSet', 403);
        }

        $parsed = new CustomHeaderAuth($header);
        $query = $modelClass::where('username', $parsed->getUsername())
            ->where('password', $parsed->getPassword());

        if ($mode === 'owned') {
            $query->where('id', $request->route('id'));
        }

        $user = $query->first();
        if (!$user) {
            return $this->reject('usernameOrPasswordIncorrect', 403);
        }

        $request->attributes->set('lab.user', $user);
        $request->attributes->set('lab.auth', 'basic-header');

        return $next($request);
    }
}
