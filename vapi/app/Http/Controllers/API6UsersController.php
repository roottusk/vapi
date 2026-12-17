<?php

namespace App\Http\Controllers;

use App\CustomClasses\CustomHeaderAuth;
use App\CustomClasses\Variables;
use App\Models\API6Users;
use Illuminate\Http\Request;

class API6UsersController extends Controller
{
    public function show(Request $request)
    {
        if($request->hasHeader('Authorization-Token') && $request->header('Authorization-Token')!="" )
        {
            $user = new CustomHeaderAuth($request->header('Authorization-Token'));
            $validuser = API6Users::where('username',$user->getUsername())->where('password',$user->getPassword())->first();

            if($validuser)
            {

                if($validuser->credit >= 100)
                {
                    $validuser['flag']=base64_decode(Variables::getAPI6Flag());

                    return $validuser;
                }
                else
                {
                    return $validuser;
                }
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
        // Mass-Assignment Fix: Never create a Model straight from the raw
        // Request Body. Explicitly allow-list only the Fields a new User is
        // allowed to set for themselves, and force Business-Rule Fields
        // [Here it is: credit; In a Payroll System it is: salary, role, company_id,
        // bank_account, mpesa_number] to their Safe Default Server-Side,
        // regardless of what the Client sends...
        $input = json_decode($request->getContent(), true) ?? [];

        $user = API6Users::create([
            'name'     => $input['name'] ?? null,
            'username' => $input['username'] ?? null,
            'password' => $input['password'] ?? null,
            'credit'   => 0, // Credit may only be earned through Business Logic, never client-supplied...
        ]);

        return $user->makeHidden('credit')->toArray();
    }
}
