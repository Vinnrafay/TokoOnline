<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProdukController;
use App\Models\Produk;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // cek role user
    if (Auth::user()->role === 'seller') {
        return redirect()->route('seller.index');
    }

    // kalau role user/pengguna → ambil produk aktif
    $produks = Produk::where('status', 'aktif')->latest()->get();
    return view('dashboard', compact('produks'));
})->middleware(['auth', 'verified'])->name('dashboard');;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:seller'])->group(function () {
    Route::get('/seller', [SellerController::class, 'index'])->name('seller.index');
    Route::get('/seller/riwayat', [SellerController::class, 'riwayat'])->name('seller.riwayat');

    Route::post('/seller/order/{id}/accept', [SellerController::class, 'acceptOrder'])->name('seller.order.accept');
    Route::post('/seller/order/{id}/decline', [SellerController::class, 'declineOrder'])->name('seller.order.decline');

    Route::resource('seller/produk', ProdukController::class);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('order/create/{id}', [OrderController::class, 'create'])->name('order.create');
    Route::post('order/store', [OrderController::class, 'store'])->name('order.store');
    Route::get('/riwayat', [OrderController::class, 'riwayat'])->name('order.riwayat');
    Route::get('/riwayat/{order}', [OrderController::class, 'show'])->name('order.show'); // <── ini wajib ada
});


require __DIR__.'/auth.php';
