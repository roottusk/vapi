<?php

namespace App\Http\Controllers;

use App\Models\API1Users;
use Illuminate\Http\Request;
use App\CustomClasses\CustomHeaderAuth;
use Exception;

class API1UsersController extends Controller
{

    public function show(Request $request,$id)
    {
        if($request->hasHeader('Authorization-Token') && $request->header('Authorization-Token')!="" )
        {
            $user = new CustomHeaderAuth($request->header('Authorization-Token'));
            $validuser = API1Users::where('username',$user->getUsername())->where('password',$user->getPassword())->first();

            if($validuser)
            {
                // BOLA Fix: Never trust the Path {id}. Only the authenticated
                // User's own Record may be returned. In a Multi-Tenant Payroll
                // System this becomes ->where('company_id', $validuser->company_id)
                // as well, so Cross-Tenant reads are blocked the same Way...
                if((int)$validuser->id !== (int)$id)
                {
                    return response(json_encode(array("success"=>"false","cause"=>"forbidden")), 403)
                    ->header('Content-Type', 'application/json');
                }

                return $validuser;
            }
            else
            {
                return response(json_encode(array("success"=>"false","cause"=>"usernameOrPasswordIncorrect")), 403)
                ->header('Content-Type', 'application/json');
            }

        }

        return response(json_encode(array("success"=>"false","cause"=>"authHeaderNotSet")), 403)
            ->header('Content-Type', 'application/json');
    }

    public function store(Request $request)
    {
        return API1Users::create(json_decode($request->getContent(), true));
    }

    public function update(Request $request, $id)
    {

        if($request->hasHeader('Authorization-Token') && $request->header('Authorization-Token')!="" )
        {
            $user = new CustomHeaderAuth($request->header('Authorization-Token'));
            $validuser = API1Users::where('username',$user->getUsername())->where('password',$user->getPassword())->first();

            if($validuser)
            {
                // BOLA Fix: An authenticated User may only update their own
                // Record. $fillable on the Model already keeps extra Fields
                // like role or company_id out of reach here, but without this
                // Check, any authenticated User could overwrite any other
                // User's Username, Password, or Name by walking {id}, which is
                // effectively an Account Takeover Primitive...
                if((int)$validuser->id !== (int)$id)
                {
                    return response(json_encode(array("success"=>"false","cause"=>"forbidden")), 403)
                    ->header('Content-Type', 'application/json');
                }

                $user = API1Users::findorFail($id);
                $user->update($request->all());

                return $user;
            }
            else
            {
                return response(json_encode(array("success"=>"false","cause"=>"usernameOrPasswordIncorrect")), 401)
                ->header('Content-Type', 'application/json');
            }

        }

        return response(json_encode(array("success"=>"false","cause"=>"authHeaderNotSet")), 403)
            ->header('Content-Type', 'application/json');
    }


}
