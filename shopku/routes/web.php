
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

// =====================================
// HALAMAN UTAMA SHOPKU
// =====================================

Route::get('/', [ProductController::class, 'index'])
    ->name('home');

// =====================================
// DETAIL PRODUK
// =====================================

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// =====================================
// LOGIN
// =====================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');

// =====================================
// REGISTER PELANGGAN
// =====================================

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');

// =====================================
// LOGOUT
// =====================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// =====================================
// AREA ADMIN
// HANYA BISA DIAKSES ADMIN
// =====================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [ProductController::class, 'dashboard'])
            ->name('admin.dashboard');

        // TAMBAH PRODUK
        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('admin.products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('admin.products.store');

        // EDIT PRODUK
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('admin.products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('admin.products.update');

        // HAPUS PRODUK
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('admin.products.destroy');

    });
