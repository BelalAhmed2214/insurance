<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/app', function () {
    return view('layouts.app');
});

Route::get('/', [HomeController::class, "home"]);

//Auth
Route::get('/login', [AuthController::class, "showLogin"])->name('login');
Route::post('/login', [AuthController::class, "login"]);
Route::post('/logout', [AuthController::class, "logout"])->name('logout');

//dashboard
Route::resource('clients', ClientController::class)->middleware('auth');
Route::get('verify/{hash}', [ClientController::class, 'verify'])->name('verify');
