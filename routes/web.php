<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PlaylistController;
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

Route::post('/videos/{video}/report', [ComplaintController::class, 'report'])->name('videos.report')->middleware('auth');
Route::post('/videos/{video}/playlist', [PlaylistController::class, 'addVideo'])->name('videos.playlist')->middleware('auth');
Route::post('/videos/{video}/react', [VideoReactionController::class, 'toggle'])->name('videos.react')->middleware('auth');
Route::post('/videos/{video}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');

Route::get('/playlist/{name}/{playlist}', [PlaylistController::class, 'show'])->whereNumber('playlist')->name('playlist.show')->middleware('auth');
Route::put('/playlists/{playlist}', [PlaylistController::class, 'update'])->name('playlists.update');
Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy'])->name('playlists.destroy');

Route::delete('/playlists/{playlist}/videos/{video}', [PlaylistController::class, 'removeVideo'])->name('playlists.videos.destroy');

Route::get('/admin/blocked_video', [Controller::class, 'blocked_video'])->name('blocked.video');
Route::patch('/admin/videos/{video}/delete', [ComplaintController::class, 'deleteVideo'])->name('admin.videos.delete');
Route::patch('/admin/videos/{video}/block', [ComplaintController::class, 'blockVideo'])->name('admin.videos.block');
Route::delete('/admin/videos/{video}/ignore', [ComplaintController::class, 'ignoreComplaints'])->name('admin.videos.ignore');

Route::get('/admin/for-consideration', [ComplaintController::class, 'consideration'])->name('admin.for_consideration');
Route::patch('/admin/videos/{video}/approve', [ComplaintController::class, 'approveVideo'])->name('admin.videos.approve');

Route::get('/watch/{name}/{id}', [Controller::class, 'video'])->whereNumber('id')->name('video');




