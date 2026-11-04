<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('users.index');
});

Route::resource('users', UserController::class);

Route::post('/users/{user}/ban', [UserController::class, 'ban'])
    ->name('users.ban');

Route::patch('/users/{user}/unban', [UserController::class, 'unban'])
    ->name('users.unban');
