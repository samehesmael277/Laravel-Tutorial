<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        // USE MIDDLEWARE in all method in this controller
        // $this->middleware("auth");
        // USE MIDDLEWARE in all method in this controller expect functions
        $this->middleware("auth")->except("returnHello", "returnRequest");
    }

    public function returnHello()
    {
        return "Hello";
    }

    public function returnRequest(Request $request)
    {
        return $request->all();
    }

    public function sayHello(Request $request, $name)
    {
        return "Hello, $name";
    }

    public function sayHelloN()
    {
        return "Hello";
    }

    public function returnJsonResponse($n)
    {
        return response()->json(
            [
                "data" => ["name" => $n]
            ]
        );
    }

    public function redirect()
    {
        return redirect('/login');
    }

    public function backToPreviousPage()
    {
        return back();
    }

    public function funWithCheckAuth($n)
    {
        $isAuthenticated =  False;
        $isAuthenticated = ($n == "Sameh");

        if ($isAuthenticated) {
            return response()->json([
                "data" => ["name" => $n]
            ]);
        } else {
            return response()->json([
                "error" => "Not Authenticated"
            ], 401);
        }
    }
}
