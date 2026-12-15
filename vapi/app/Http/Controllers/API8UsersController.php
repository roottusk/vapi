<?php

namespace App\Http\Controllers;

use App\Models\API8Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class API8UsersController extends Controller
{
    public function login(Request $request)
    {
        // Intentionally vulnerable to SQL injection (API8).
        $user = DB::table('a_p_i8_users')
            ->select('username', 'authkey')
            ->whereRaw(
                "username='" . $request->input('username') . "' AND password='" . $request->input('password') . "'"
            )
            ->first();

        if ($user) {
            return response()->json([
                'success' => 'true',
                'authkey' => $user->authkey,
            ]);
        }

        return response()->json([
            'success' => 'false',
            'cause' => 'IncorrectUsernameOrPassword',
        ], 403);
    }

    public function showsecret(Request $request)
    {
        return $request->attributes->get('lab.user');
    }
}
