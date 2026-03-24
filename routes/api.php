<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PostController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'SinIn']);


Route::middleware('auth:sanctum')->group(function (){
Route::post('/logout', [AuthController::class, 'LogOut']);
    Route::resource('posts', PostController::class);

});
