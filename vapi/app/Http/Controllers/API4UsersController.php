<?php

namespace App\Http\Controllers;

use App\CustomClasses\Variables;
use App\Models\API4Users;
use Illuminate\Http\Request;

class API4UsersController extends Controller
{
    public function login(Request $request)
    {
        $mobile = $request->input('mobileno');
        if (strlen((string) $mobile) === 10 && is_numeric($mobile)) {
            return response()->json([
                'success' => 'true',
                'msg' => '4 Digit OTP sent on mobile no.',
            ]);
        }

        return response()->json([
            'success' => 'false',
            'msg' => 'Invalid Mobile No.',
        ]);
    }

    public function verify(Request $request)
    {
        // Intentionally no rate limiting (API4 exercise).
        $otp = $request->input('otp');
        if (strlen((string) $otp) === 4 && is_numeric($otp)) {
            if ((string) $otp === base64_decode(Variables::getAPI4OTP())) {
                return response()->json([
                    'success' => 'true',
                    'key' => base64_decode(Variables::getAPI4APIKey()),
                ]);
            }

            return response()->json([
                'success' => 'false',
                'cause' => 'Invalid OTP',
            ], 403);
        }

        return response()->json([
            'success' => 'false',
            'msg' => 'Invalid OTP',
        ], 403);
    }

    public function show(Request $request)
    {
        return API4Users::all();
    }
}
