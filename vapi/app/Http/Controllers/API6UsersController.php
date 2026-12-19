<?php

namespace App\Http\Controllers;

use App\CustomClasses\Variables;
use App\Models\API6Users;
use Illuminate\Http\Request;

class API6UsersController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->attributes->get('lab.user');

        if ($user->credit >= 100) {
            $user['flag'] = base64_decode(Variables::getAPI6Flag());
        }

        return $user;
    }

    public function store(Request $request)
    {
        // Mass assignment: credit is fillable on the model.
        return API6Users::create(json_decode($request->getContent(), true))
            ->makeHidden('credit')
            ->toArray();
    }
}
