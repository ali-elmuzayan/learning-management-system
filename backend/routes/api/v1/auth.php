<?php

use App\Http\Controllers\Api\Auth\UserController;
use Illuminate\Support\Facades\Route;



// Authenticate users; 
Route::prefix("auth")->group(function () {
    Route::post("/login", [UserController::class, 'login'])->name('auth.user.login');
    Route::post("/register", [UserController::class, 'register'])->name('auth.user.register');
    Route::post("/logout", [UserController::class, 'logout'])->name('auth.user.logout');
    Route::middleware('auth:sanctum')->get("/me", [UserController::class, 'me'])->name('auth.user.me');
}); 