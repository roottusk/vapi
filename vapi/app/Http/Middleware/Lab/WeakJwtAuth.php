<?php

namespace App\Http\Middleware\Lab;

use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;

/**
 * Arena JustWeakToken: HS256 with a hard-coded key and intentional 'none' alg acceptance.
 */
class WeakJwtAuth
{
    use RejectUnless;

    public const LAB_KEY = 'YouNeverGonnaGetThisOne';

    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('Authorization-Token');
        if ($token === null || $token === '') {
            return $this->reject('authHeaderNotSet', 403);
        }

        try {
            $decoded = $this->decodeLabToken($token);
        } catch (Exception $e) {
            return $this->reject('JWT Exception', 403);
        }

        if (!isset($decoded['exp']) || time() > $decoded['exp']) {
            return $this->reject('Token Expired', 403);
        }

        $request->attributes->set('lab.jwt', $decoded);
        $request->attributes->set('lab.auth', 'weak-jwt');

        return $next($request);
    }

    /**
     * Intentionally accepts alg=none for the JWT arena exercise.
     */
    private function decodeLabToken(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) < 2) {
            throw new Exception('Malformed JWT');
        }

        $headerJson = JWT::urlsafeB64Decode($parts[0]);
        $header = json_decode($headerJson, true);
        $alg = strtolower((string) ($header['alg'] ?? ''));

        if ($alg === 'none') {
            $payloadJson = JWT::urlsafeB64Decode($parts[1]);
            $payload = json_decode($payloadJson, true);
            if (!is_array($payload)) {
                throw new Exception('Malformed JWT payload');
            }

            return $payload;
        }

        JWT::$leeway = 60;

        return (array) JWT::decode($token, new Key(self::LAB_KEY, 'HS256'));
    }
}
