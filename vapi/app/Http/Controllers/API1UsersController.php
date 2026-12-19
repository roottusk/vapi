<?php

namespace App\Http\Controllers;

use App\Models\API1Users;
use Illuminate\Http\Request;

class API1UsersController extends Controller
{
    public function show(Request $request, $id)
    {
        // BOLA: caller is authenticated (lab.basic) but any {id} is returned.
        return API1Users::find($id);
    }

    public function store(Request $request)
    {
        return API1Users::create(json_decode($request->getContent(), true));
    }

    public function update(Request $request, $id)
    {
        // BOLA: authenticated user may update any object id.
        $user = API1Users::findOrFail($id);
        $user->update($request->all());

        return $user;
    }
}
