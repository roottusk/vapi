<?php

namespace App\Http\Controllers;

use App\CustomClasses\Variables;
use App\Models\API7Users;
use Illuminate\Http\Request;

class API7UsersController extends Controller
{
    public function login(Request $request)
    {
        $user = $request->attributes->get('lab.user');

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION['uname'] = $user->username;

        return response()->json([
            'success' => 'true',
            'msg' => 'User logged in',
        ]);
    }

    public function store(Request $request)
    {
        $payload = json_decode($request->getContent(), true);
        $payload['authkey'] = hash(
            'sha256',
            $payload['username'] . $payload['password'] . base64_decode(Variables::getAPI7SecretSalt())
        );

        return API7Users::create($payload)->makeHidden('authkey')->toArray();
    }

    public function logout(Request $request)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION['uname'] = '';
        session_destroy();

        return response()->json([
            'success' => 'true',
            'msg' => 'User logged out',
        ]);
    }

    public function showkey(Request $request)
    {
        $user = $request->attributes->get('lab.user');
        $origin = $request->header('Origin');

        // Security misconfiguration: reflect Origin and allow credentials.
        if ($origin !== null && trim($origin) !== '') {
            return response(
                ['flag' => base64_decode(Variables::getAPI7Flag()), 'user' => $user],
                200
            )
                ->header('Content-Type', 'application/json')
                ->header('Access-Control-Allow-Origin', $origin)
                ->header('Access-Control-Allow-Credentials', 'true');
        }

        return response($user, 200)
            ->header('Content-Type', 'application/json')
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Credentials', 'true');
    }
}
