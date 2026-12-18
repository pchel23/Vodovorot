<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\VideoReactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [Controller::class, 'index'])->name('index');
Route::post('/form_login/login', [AuthController::class, 'login'])->name("login");
Route::get('/form_login', [AuthController::class, 'authorization'])->name("authorization");
Route::post('/form_registration/registration', [AuthController::class, 'user_create'])->name("reg");
Route::get('/form_registration', [AuthController::class, 'registration'])->name("registration");

Route::post('/form_edit_user/edit', [AuthController::class, 'edit_user'])->name("edit_user");
Route::get('/form_edit_user', [AuthController::class, 'edit'])->name("edit");
Route::post('/logout', [AuthController::class, 'logout'])->name("logout");
Route::get('/profile', [Controller::class, 'profile'])->name('profile');

Route::post('/form_add_video/add', [VideoController::class, 'video_add'])->name('video_add');
Route::get('/form_add_video', [VideoController::class, 'form_video_add'])->name('form_video_add');

Route::post('/form_edit_video/{video}/edit', [VideoController::class, 'video_edit'])->name('video_edit');
Route::get('/form_edit_video/{video}', [VideoController::class, 'form_video_edit'])->name('form_video_edit');

Route::delete('/delete_video/{video}', [VideoController::class, 'destroy'])->name('video_delete');

Route::post('/videos/{video}/react', [VideoReactionController::class, 'toggle'])->name('videos.react')->middleware('auth');

Route::post('/videos/{video}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');

Route::get('/watch/{name}/{video}', [VideoController::class, 'video'])->whereNumber('video')->name('video');



