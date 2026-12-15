<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

Route::get('/', [Controller::class, 'index'])->name('index');
Route::get('/login', [AuthController::class, 'authorization'])->name("authorization");
Route::post('/login', [AuthController::class, 'login'])->name("login");
Route::get('/registration', [AuthController::class, 'registration'])->name("registration");
Route::post('/registration/create', [AuthController::class, 'user_create'])->name("reg");
Route::get('/edit_user', [AuthController::class, 'edit'])->name("edit");
Route::post('/edit_user/edit', [AuthController::class, 'edit_user'])->name("edit_user");
Route::post('/logout', [AuthController::class, 'logout'])->name("logout");
Route::get('/profile', [Controller::class, 'profile'])->name('profile');


