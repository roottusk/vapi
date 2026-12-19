<?php

namespace App\Http\Controllers;

use App\Models\API2Users;
use Illuminate\Http\Request;

class API2UsersController extends Controller
{
    public function login(Request $request)
    {
        $user = API2Users::where('email', $request->input('email'))
            ->where('password', $request->input('password'))
            ->first();

        if ($user) {
            return response()->json([
                'success' => 'true',
                'token' => $user->token,
            ]);
        }

        return response()->json([
            'success' => 'false',
            'cause' => 'usernameOrPasswordIncorrect',
        ], 401);
    }

    public function show(Request $request)
    {
        // Broken auth teaching point: any valid token returns ALL users.
        return API2Users::all();
    }
}
