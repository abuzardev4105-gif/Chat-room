<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes (not logged in)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserController::class, 'get'])->name('login');
    Route::post('/login', [UserController::class, 'post'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (logged in users only)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    //   == welcome ==   //
    Route::get('/', [ChatController::class,'get'])->name('welcome');



    //   == chat ==   //
    Route::post('/chat',[ChatController::class,'post'])->name('chat.send');



    //   == logout ==   //
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});
