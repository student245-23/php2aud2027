<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;

Route::get('/', [ProductsController::class, 'index']);

//Route::resource("products",ProductsController::class);

Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create')->middleware('admin');
Route::post('/products', [ProductsController::class, 'store'])->name('products.store')->middleware('admin');
Route::delete('/products/{id}', [ProductsController::class, 'destroy'])->name('products.destroy')->middleware('admin');
Route::get("/products/edit/{id}", [ProductsController::class, 'edit'])->name('products.edit')->middleware('admin');
Route::put("/products/edit/{id}", [ProductsController::class, 'update'])->name('products.update')->middleware('admin');

Route::get("/register", [\App\Http\Controllers\UsersController::class, "index"])->name("users.register");
Route::post("/register", [\App\Http\Controllers\UsersController::class, "store"])->name("users.do-register");
Route::get("/login", [\App\Http\Controllers\UsersController::class, "loginForm"])->name("users.login");
Route::post("/login", [\App\Http\Controllers\UsersController::class, "login"])->name("users.do-login");
Route::get("/logout", [\App\Http\Controllers\UsersController::class, "logout"])->name("users.logout");
Route::view("/not-found", "not-found")->name("not-found");


Route::get("/cart", [\App\Http\Controllers\CartController::class, "index"])->name("cart");

Route::post("/cart", [\App\Http\Controllers\CartController::class, "store"])->name("cart.store");
