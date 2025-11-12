<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// Default redirect ke dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// ✅ Auth untuk tamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// ✅ Dashboard publik (produk)
Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');

// ✅ Detail produk (semua boleh akses)
Route::get('/product/{product}', [ProductController::class, 'detail'])->name('product.detail');

// ✅ Tombol beli
Route::post('/product/{product}/buy', [ProductController::class, 'buy'])->name('product.buy');


// CUSTOMER AREA
Route::middleware('auth')->group(function () {

    // ✅ CART UI
    Route::get('/my-cart', [CartController::class, 'cartPage'])->name('cart.page');
    Route::post('/my-cart/update', [CartController::class, 'updateCartItem'])->name('cart.update');
    Route::post('/my-cart/remove', [CartController::class, 'removeItem'])->name('cart.remove');
    Route::post('/my-cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // ✅ CHECKOUT
    Route::get('/checkout', [OrderController::class, 'checkoutPage'])->name('checkout.page');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.process');

    // ✅ Riwayat pesanan user
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{order}', [OrderController::class, 'show'])->name('orders.detail');
    Route::post('/my-orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // ✅ Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ✅ Form pengajuan toko (khusus customer)
    Route::get('/store/create', [StoreController::class, 'showCreateForm'])->name('store.create.form');
    Route::post('/store/create', [StoreController::class, 'createStore'])->name('store.create.process');

    Route::get('/settings', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/settings/update', [ProfileController::class, 'update'])->name('profile.update');
});


// VENDOR AREA
Route::middleware(['auth', 'role:vendor'])->group(function () {

    // ✅ Dashboard vendor
    Route::get('/vendor/dashboard', fn() => view('vendor.dashboard'))->name('vendor.dashboard');

    // ✅ Kelola produk vendor
    Route::get('/vendor/products', [ProductController::class, 'vendorList'])->name('vendor.products');
    Route::get('/vendor/products/create', [ProductController::class, 'vendorCreate'])->name('vendor.products.create');
    Route::post('/vendor/products/store', [ProductController::class, 'vendorStore'])->name('vendor.products.store');
    Route::get('/vendor/products/{product}/edit', [ProductController::class, 'vendorEdit'])->name('vendor.products.edit');
    Route::put('/vendor/products/{product}/update', [ProductController::class, 'vendorUpdate'])->name('vendor.products.update');
    Route::delete('/vendor/products/{product}', [ProductController::class, 'vendorDelete'])->name('vendor.products.delete');
});


// ADMIN AREA
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard utama admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // ✅ Kelola Pesanan
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::put('/admin/orders/{order}', [AdminController::class, 'updateOrder'])->name('admin.orders.update');
    Route::post('/admin/orders/{order}/update-payment', [AdminController::class, 'updatePayment'])
        ->name('admin.orders.updatePayment');

    // ✅ Kelola Pengajuan Toko
    Route::get('/admin/stores', [AdminController::class, 'stores'])->name('admin.stores');
    Route::post('/admin/stores/{store}/approve', [AdminController::class, 'approveStore'])->name('admin.stores.approve');
    Route::post('/admin/stores/{store}/reject', [AdminController::class, 'rejectStore'])->name('admin.stores.reject');

    // ✅ Kelola Produk
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/admin/products/store', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/admin/products/{product}/update', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');

    // ✅ Kelola User
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::put('/admin/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.updateRole');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
});