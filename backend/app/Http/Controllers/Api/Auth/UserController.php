<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;

class UserController extends Controller
{
    public function login(LoginRequest $request) 
    {

        $authInfo = $request->authenticate(); 
        return response()->json([
            "token"=> $authInfo['token'],
            "user"=> $authInfo['user'],
            "message'" => "you are had login successfully",
        ]);
    }

    public function me() {
        return response()->json([
            "data" => auth()->user(),
        ]);
    }

    public function register()
    {
        return response()->json([
            "message'" => "you are had register successfully",
        ]);
    }

    public function logout()
    {
        return response()->json([
            "message'" => "you are had logout successfully",
        ]);
    }
}
