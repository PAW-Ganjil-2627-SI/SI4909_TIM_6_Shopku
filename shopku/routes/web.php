
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\AlamatController;
// =====================================
// HALAMAN UTAMA SHOPKU
// =====================================

Route::get('/', [ProductController::class, 'index'])
    ->name('home');

// =====================================
// DETAIL PRODUK
// =====================================

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->whereNumber('id')->name('products.show');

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
// halaman profil
Route::get('/pengaturanprofil', fn () => redirect()->route('alamat.index'));
Route::post('/profil', [PelangganController::class, 'simpan'])->name('profil.simpan');
Route::resource('alamat', AlamatController::class)->except(['create', 'show']);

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
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/ubah', [CartController::class, 'update'])->name('cart.update');

//Voucher
Route::get('/admin/voucher', [VoucherController::class, 'admin'])
    ->name('voucher.admin');

// Menambahkan voucher
Route::post('/admin/voucher', [VoucherController::class, 'store'])
    ->name('voucher.store');

// Mengedit voucher
Route::put('/admin/voucher/{id}', [VoucherController::class, 'update'])
    ->name('voucher.update');

// Menghapus voucher
Route::delete('/admin/voucher/{id}', [VoucherController::class, 'destroy'])
    ->name('voucher.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/ongkir', [CheckoutController::class, 'quote'])->name('shipping.quote');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/berhasil', [OrderController::class, 'success'])->name('orders.success');
});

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

    Route::get('api/products', function () {
            return response()->json([
                'status' => 'success',
                'data' => \App\Models\Product::all()
            ]);
        });

        // Endpoint API untuk praktikum deployment
Route::get('/api/alamat', function () {
    return \App\Models\Alamat::all();
});
