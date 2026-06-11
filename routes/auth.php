<?php

use App\Http\Controllers\Auth\Logoutcontroller;
use App\Livewire\Auth\AuthenticationController;
use App\Livewire\Auth\DashboardController;
use App\Livewire\Auth\RegisterController;
use App\Livewire\Auth\VerifyController;
use App\Livewire\Pages\BankAccountController;
use App\Livewire\Pages\BankController;
use App\Livewire\Pages\CustomerController;
use App\Livewire\Pages\DesignationController;
use App\Livewire\Pages\EmployeeController;
use App\Livewire\Pages\InvoiceController;
use App\Livewire\Pages\ItemController;
use App\Livewire\Pages\PhoneController;
use App\Livewire\Pages\PurchaseController;
use App\Livewire\Pages\PurchaseItemController;
use App\Livewire\Pages\SupplierController;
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

    Route::get('customers', CustomerController::class)
        ->name('customers');

    Route::get('designations', DesignationController::class)
        ->name('designations');

    Route::get('suppliers', SupplierController::class)
        ->name('suppliers');

    Route::get('employees', EmployeeController::class)
        ->name('employees');

    Route::get('bank', BankController::class)
        ->name('bank');

    Route::get('bank/account', BankAccountController::class)
        ->name('bank.account');

    Route::get('phonebook', PhoneController::class)
        ->name('phonebook');

    Route::get('items', ItemController::class)
        ->name('items');

    Route::get('purcheses/list', PurchaseItemController::class)
        ->name('purcheses.list');
        
    Route::get('purcheses/{invoice?}', PurchaseController::class)
        ->name('purcheses');
});


Route::get('session', function () {
    return session()->all();
});
