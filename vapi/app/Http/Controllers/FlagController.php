<?php

namespace App\Http\Controllers;

use App\Models\Flags;
use Illuminate\Http\Request;

class FlagController extends Controller
{
    public function verify(Request $request)
    {
        $challengeid = $request->input('challengeid');
        $flag = $request->input('flag');

        $valid = Flags::where('challengeid', $challengeid)
            ->where('flag', $flag)
            ->exists();

        return response()->json([
            'success' => $valid ? 'true' : 'false',
        ]);
    }
}
