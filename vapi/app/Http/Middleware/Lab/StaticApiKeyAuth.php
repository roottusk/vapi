<?php

namespace App\Http\Middleware\Lab;

use App\CustomClasses\Variables;
use Closure;
use Illuminate\Http\Request;

/**
 * API4: fixed lab API key in Authorization-Token after OTP flow.
 * Key material lives in Variables (intentionally discoverable for the exercise).
 */
class StaticApiKeyAuth
{
    use RejectUnless;

    public function handle(Request $request, Closure $next)
    {
        $key = $request->header('Authorization-Token');
        if ($key === null || $key === '') {
            return $this->reject('authHeaderNotSet', 403);
        }

        $expected = base64_decode(Variables::getAPI4APIKey(), true);
        if ($expected === false || !hash_equals($expected, $key)) {
            return $this->reject('InvalidAuthHeader', 403);
        }

        $request->attributes->set('lab.auth', 'static-api-key');

        return $next($request);
    }
}
