<?php

use App\Http\Controllers\Auth\Logoutcontroller;
use App\Livewire\Auth\AuthenticationController;
use App\Livewire\Auth\DashboardController;
use App\Livewire\Auth\RegisterController;
use App\Livewire\Auth\VerifyController;
use App\Livewire\permission\PermissionController;
use App\Livewire\permission\RoleController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
    Route::get('/', AuthenticationController::class)
        ->name('login');
});

Route::get('verify/{email}/{indicator}', VerifyController::class)
    ->name('verify');

route::middleware(['auth'])->group(function () {
    Route::post('logout', [Logoutcontroller::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'unverified'])->group(function () {
    Route::get('dashboard', DashboardController::class)
        ->name('dashboard');


    Route::get('admins', RegisterController::class)
        ->name('admins');

    Route::get('permission', PermissionController::class)
        ->name('permission');

    Route::get('role', RoleController::class)
        ->name('role');
});


Route::get('session', function () {
    return session()->all();
});
