<?php

namespace App\Http\Middleware\Lab;

use Closure;
use Illuminate\Http\Request;

/**
 * API7: PHP session-based auth after login.
 * Intentionally uses native $_SESSION (misconfiguration / CORS teaching surface).
 */
class SessionUserAuth
{
    use RejectUnless;

    public function handle(Request $request, Closure $next, string $modelClass)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['uname']) || $_SESSION['uname'] === '') {
            return $this->reject('userNotLoggedIn', 403);
        }

        $user = $modelClass::where('username', $_SESSION['uname'])->first();
        if (!$user) {
            return $this->reject('usernameOrPasswordIncorrect', 403);
        }

        $request->attributes->set('lab.user', $user);
        $request->attributes->set('lab.auth', 'php-session');

        return $next($request);
    }
}
