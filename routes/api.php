<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get("/sayHello", function () {
    return "Hello api";
});

Route::post("/postHello", function () {
    return response()->json([
        "data" => "Success"
    ]);
});

Route::delete("/deleteSomethig", function () {
    return response()->json([
        "data" => "Success"
    ]);
});

Route::put("/deleteSomethig", function () {
    return response()->json([
        "data" => "Success"
    ]);
});

Route::patch("/patchSomethig", function () {
    return response()->json([
        "data" => "Success"
    ]);
});

Route::post("/receiveParams", function (Request $request) {
    $name = $request->input("name");
    $email = $request->input("email");
    $age = $request->input("age");
    // dd($name, $email, $age);
    return $request->all();
});

Route::post('/createRandomUser', UserController::class . '@createRandomUser');

Route::post("/createArticle", ArticleController::class . "@createArticle");

Route::get("/getArticles", ArticleController::class . "@getArticles");

Route::get("/getArticle/{id}", ArticleController::class . "@getArticle");

Route::delete("/deleteArticle/{id}", ArticleController::class . "@deleteArticle");

// REQUIRED PATH
Route::put("/updateArticle/{id}", ArticleController::class . "@updateArticle");

Route::post("/register", UserController::class . "@register");

Route::post("/login", UserController::class . "@login");

Route::post("/createArticleWithAuth", ArticleController::class . "@createArticle")->middleware("auth:sanctum");
