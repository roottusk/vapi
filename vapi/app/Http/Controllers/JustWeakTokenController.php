<?php

namespace App\Http\Controllers;

use App\CustomClasses\Variables;
use App\Http\Middleware\Lab\WeakJwtAuth;
use App\Models\JustWeakTokens;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;

class JustWeakTokenController extends Controller
{
    public function show(Request $request)
    {
        $decoded = $request->attributes->get('lab.jwt');

        if (($decoded['role'] ?? null) === 'user') {
            return response()->json([
                'success' => 'true',
                'text' => 'Just Your Usual Text',
            ]);
        }

        if (($decoded['role'] ?? null) === 'admin') {
            return response()->json([
                'success' => 'true',
                'text' => base64_decode(Variables::getJWTFlag()),
            ]);
        }

        return response()->json([
            'success' => 'false',
            'cause' => 'JWT Exception',
        ], 403);
    }

    public function store(Request $request)
    {
        $payload = [
            'iss' => 'vapi',
            'aud' => 'vapi',
            'role' => 'user',
            'iat' => time(),
            'exp' => time() + 1800,
        ];
        $jwt = JWT::encode($payload, WeakJwtAuth::LAB_KEY, 'HS256');

        if (JustWeakTokens::create(json_decode($request->getContent(), true))) {
            return response()->json([
                'success' => 'true',
                'token' => $jwt,
            ]);
        }

        return response()->json(['success' => 'false'], 400);
    }
}
