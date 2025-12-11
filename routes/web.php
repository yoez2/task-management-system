<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::post('/upload',[homeController::class,'upload']);
Route::get('/view',[HomeController::class,'view']);
Route::get('/delete/{id}', [homeController::class, 'delete']);
Route::get('/search',[homeController::class,'search']);
Route::get('/edit/{id}', [homeController::class, 'edit']);
Route::post('/update/{id}', [homeController::class, 'update']);
