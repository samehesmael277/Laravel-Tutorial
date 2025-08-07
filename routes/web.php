<?php

use App\Http\Controllers\Controller;
use App\Http\Middleware\TestMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return "Hello world, I'm sameh esamel";
});

// same thing
Route::get('/hello_v2', "App\Http\Controllers\Controller@returnHello");
Route::get('/hello_v3', Controller::class . "@returnHello");
// return request
Route::get('/hello_v4', Controller::class . "@returnRequest");
// path
Route::get('/sayHello/{name}', Controller::class . "@sayHello");
// json
Route::get('/returnJsonResponse/{name}', Controller::class . "@returnJsonResponse");
// redirect
Route::get('/redirect_me', Controller::class . "@redirect");
// back
Route::get('/back', Controller::class . "@backToPreviousPage");
// route with middleware
Route::get('/my_name_is/{name}', Controller::class . "@funWithCheckAuth")->middleware(TestMiddleware::class);

// OPTIONAL PATH
Route::get('/show-number/{id?}', function () {
    return "welcome";
})->name("number_route"); // route_name USE IT -> route("number_route)

Route::get("/say-hello", [App\Http\Controllers\Controller::class, 'sayHelloN']);

// get inside call like this -> users/show OR users/update
Route::prefix("users")->group(function () {
    Route::get("show", function () {
        return "Show all users";
    });
    Route::get("update", function () {
        return "update user";
    });
});

// get inside call like this -> admin/show OR admin/update
Route::group(
    [
        "prefix" => "admin",
        // USE middleware inside group
        "middleware" => "auth"
    ],
    function () {
        Route::get("show", function () {
            return "Show all admins";
        });
        Route::get("update", function () {
            return "update admin";
        });
    }
);
