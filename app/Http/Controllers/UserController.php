<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function createRandomUser(Request $request)
    {
        $user = User::create(
            [
                "name" => "Sameh",
                "email" => "sameh1@gmail.com",
                "password" => "123456"
            ]
        );
        return $user;
    }

    public function register(Request $request)
    {
        $newUser = User::create(
            [
                "name" => $request->input("name"),
                "email" => $request->input("email"),
                "password" => $request->input("password")
            ]
        );
        return $newUser;
    }

    public function login(Request $request)
    {
        $user = User::where("email", $request->input("email"))->first();

        if (!$user) {
            return response()->json(["message", "user not found"], 401);
        }

        // if ($user->password != $request->input("password")) {
        // }

        if (!Hash::check($request->input("password"), $user->password)) {
            return response()->json(["message", "password is wrong"], 401);
        }

        $token = $user->createToken("auth_token")->plainTextToken;

        return response()->json(
            [
                "data" => $user,
                "token" => $token
            ]
        );
    }
}
