<?php

use App\Http\Controllers\LegacyUserController;
use App\Http\Controllers\LegacyAuthController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('legacy.index');
});

Route::get('/legacy/login', [LegacyAuthController::class, 'showLogin'])->name('legacy.login');
Route::post('/legacy/login', [LegacyAuthController::class, 'login'])->name('legacy.login.post');
Route::post('/legacy/logout', [LegacyAuthController::class, 'logout'])->name('legacy.logout');

Route::get('/legacy/users', [LegacyUserController::class, 'index'])->name('legacy.index');
Route::get('/legacy/users/create', [LegacyUserController::class, 'create'])->name('legacy.create');
Route::post('/legacy/users', [LegacyUserController::class, 'store'])->name('legacy.store');
Route::get('/legacy/users/{id}/edit', [LegacyUserController::class, 'edit'])->name('legacy.edit');
Route::put('/legacy/users/{id}', [LegacyUserController::class, 'update'])->name('legacy.update');
Route::get('/legacy/admin', [LegacyUserController::class, 'admin'])->name('legacy.admin');
Route::post('/legacy/users/{id}/delete', [LegacyUserController::class, 'destroy'])->name('legacy.destroy');

Route::get('/users/{user}/profile', [UserProfileController::class, 'show']);
Route::post('/users/{user}/profile', [UserProfileController::class, 'store']);
