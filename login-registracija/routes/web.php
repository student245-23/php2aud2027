<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource("products",ProductsController::class);
Route::get("/register", [\App\Http\Controllers\UsersController::class, "index"])->name("users.register");
Route::post("/register", [\App\Http\Controllers\UsersController::class, "store"])->name("users.do-register");
Route::get("/login", [\App\Http\Controllers\UsersController::class, "loginForm"])->name("users.login");
Route::post("/login", [\App\Http\Controllers\UsersController::class, "login"])->name("users.do-login");
Route::get("/logout", [\App\Http\Controllers\UsersController::class, "logout"])->name("users.logout");
