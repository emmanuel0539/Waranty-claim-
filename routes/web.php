<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClaimController;

use App\Http\Controllers\Customer\AuthController
    as CustomerAuthController;

use App\Http\Controllers\Customer\DashboardController
    as CustomerDashboardController;

/*
|--------------------------------------------------------------------------
| Public Welcome Page
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'welcome'])
    ->name('welcome');

Route::redirect('/login', '/')
    ->name('login');

/*
|--------------------------------------------------------------------------
| Guest Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [
        AuthController::class, 'adminLogin'
    ])->name('admin.login');

    Route::post('/admin/login', [
        AuthController::class, 'authenticateAdmin'
    ])->middleware('throttle:5,1')
      ->name('admin.login.submit');

    Route::get('/customer/login', [
        AuthController::class, 'customerLogin'
    ])->name('customer.login');

    Route::post('/customer/login', [
        AuthController::class, 'authenticateCustomer'
    ])->middleware('throttle:5,1')
      ->name('customer.login.submit');

    Route::get('/customer/register', [
        CustomerAuthController::class, 'register'
    ])->name('register');

    Route::post('/customer/register', [
        CustomerAuthController::class, 'store'
    ])->middleware('throttle:5,1')
      ->name('register.submit');
});

/*
|--------------------------------------------------------------------------
| Administrator Portal
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active', 'role:admin'])
    ->group(function () {

        Route::get('/admin/dashboard', [
            DashboardController::class, 'index'
        ])->name('dashboard');

        Route::resource('customers', CustomerController::class)
            ->except(['show']);

        Route::resource('products', ProductController::class)
            ->except(['show']);

        Route::resource('claims', ClaimController::class);
    });

/*
|--------------------------------------------------------------------------
| Customer Portal
|--------------------------------------------------------------------------
*/

Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'active', 'role:customer'])
    ->group(function () {

        Route::get('/dashboard', [
            CustomerDashboardController::class, 'index'
        ])->name('dashboard');

        Route::get('/profile', [
            \App\Http\Controllers\Customer\ProfileController::class,
            'edit'
        ])->name('profile.edit');

        Route::put('/profile', [
            \App\Http\Controllers\Customer\ProfileController::class,
            'update'
        ])->name('profile.update');

        Route::get('/products', [
            \App\Http\Controllers\Customer\PurchasedProductController::class,
            'index'
        ])->name('products.index');

        Route::get('/products/create', [
            \App\Http\Controllers\Customer\PurchasedProductController::class,
            'create'
        ])->name('products.create');

        Route::post('/products', [
            \App\Http\Controllers\Customer\PurchasedProductController::class,
            'store'
        ])->name('products.store');

        Route::get('/products/{purchase}/receipt', [
            \App\Http\Controllers\Customer\PurchasedProductController::class,
            'receipt'
        ])->name('products.receipt');
    });
/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
