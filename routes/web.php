<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman utama Bengkel Sparepart
Route::get('/', [HomeController::class, 'index'])->name('home');

// Detail produk
Route::get('/produk/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

// Dashboard setelah login
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('pelanggan.dashboard');
})->middleware('auth')->name('dashboard');

// Dashboard Admin
Route::get('/admin/dashboard', function () {
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    return app(\App\Http\Controllers\Admin\PanelController::class)->dashboard();
})->middleware('auth')->name('admin.dashboard');

// Route Kelola Produk Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Daftar produk
    Route::get('/products', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(AdminProductController::class)->index();
    })->name('products');

    // Form tambah produk
    Route::get('/products/create', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(AdminProductController::class)->create();
    })->name('products.create');

    // Simpan produk baru
    Route::post('/products', function (Request $request) {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(AdminProductController::class)->store($request);
    })->name('products.store');

    // Form edit produk
    Route::get('/products/{product}/edit', function (Product $product) {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(AdminProductController::class)->edit($product);
    })->name('products.edit');

    // Simpan perubahan produk
    Route::put('/products/{product}', function (Request $request, Product $product) {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(AdminProductController::class)->update($request, $product);
    })->name('products.update');

    // Hapus produk
    Route::delete('/products/{product}', function (Product $product) {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return app(AdminProductController::class)->destroy($product);
    })->name('products.destroy');
});

// Dashboard Pelanggan
Route::get('/pelanggan/dashboard', function () {
    if (auth()->user()->role !== 'pelanggan') {
        abort(403);
    }

    return view('pelanggan.dashboard');
})->middleware('auth')->name('pelanggan.dashboard');

// Profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/tentang', 'tentang')->name('about');

// Panel admin & ulasan
Route::middleware('auth')->group(function () {
    Route::controller(\App\Http\Controllers\Admin\PanelController::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/categories', 'categories')->name('categories');
        Route::post('/categories', 'saveCategory')->name('categories.store');
        Route::put('/categories/{category}', 'saveCategory')->name('categories.update');
        Route::delete('/categories/{category}', 'deleteCategory')->name('categories.destroy');
        Route::get('/users', 'users')->name('users');
    });
    Route::post('/ulasan/{product}', [ProductController::class, 'review'])->name('reviews.store');
});

// Keranjang & pesanan
Route::controller(\App\Http\Controllers\ShopController::class)->group(function () {
    Route::get('/keranjang', 'cart')->name('cart.index');
    Route::post('/keranjang/{product}', 'add')->name('cart.add');
    Route::patch('/keranjang/{product}', 'update')->name('cart.update');
    Route::middleware('auth')->group(function () {
        Route::post('/checkout', 'checkout')->name('checkout');
        Route::get('/pesanan', 'orders')->name('orders.index');
        Route::get('/pesanan/{order}', 'invoice')->name('orders.invoice');
        Route::post('/pesanan/{order}/bukti', 'upload')->name('orders.upload');
        Route::get('/pesanan/{order}/bukti', 'proof')->name('orders.proof');
        Route::patch('/admin/orders/{order}/bayar', 'verify')->name('admin.orders.verify');
        Route::get('/admin/orders', 'orders')->name('admin.orders');
        Route::patch('/admin/orders/{order}', 'status')->name('admin.orders.update');
    });
});

require __DIR__.'/auth.php';
