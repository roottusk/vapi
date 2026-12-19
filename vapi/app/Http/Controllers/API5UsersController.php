<?php

namespace App\Http\Controllers;

use App\Models\API5Users;
use Illuminate\Http\Request;

class API5UsersController extends Controller
{
    public function show(Request $request, $id)
    {
        // Object-level check enforced by lab.basic:...,owned
        return API5Users::find($id);
    }

    public function store(Request $request)
    {
        return API5Users::create(json_decode($request->getContent(), true));
    }

    public function showall(Request $request)
    {
        // BFLA: any authenticated user can list everyone (admin-style route).
        return API5Users::all();
    }
}
