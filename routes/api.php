<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\AuthuserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ImagesController;
use App\Http\Controllers\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware(['auth:sanctum'])->group(function () {
    Route::resource('/users', userController::class)->middleware('role:admin');
    Route::get('/userinfo', [usercontroller::class, "userinfo"]);
});


Route::resource('/category', CategoryController::class);
Route::resource('/product', ProductController::class);
Route::resource('/image', ImagesController::class);
Route::post('/login', [AuthuserController::class, 'login']);
Route::post('/register', [AuthuserController::class, 'register']);
Route::post('/logout', [AuthuserController::class, 'logout']);
