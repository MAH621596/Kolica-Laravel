<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuthController;

Route::get("/test", function() {
    return ["name" => "Maha Khan", "laravelTest" => "ON"];
});

Route::post("signup", [UserAuthController::class, "signup"]);
Route::post("login", [UserAuthController::class, "login"]);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserAuthController::class, 'logout']);
});