<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;

Route::group(['as' => 'auth.', 'prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login'])->name('login');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('resetPassword');
    Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->name('forgotPassword');
    Route::post('verify-email-change', [AuthController::class, 'verifyEmailChange'])->name('verifyEmailChange');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('me', [AuthController::class, 'me'])->name('me');
});

Route::group(['as' => 'workers.', 'prefix' => 'workers'], function () {
    Route::get('/', [WorkerController::class, 'list'])->name('list');
});
