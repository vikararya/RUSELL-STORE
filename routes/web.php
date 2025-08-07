<?php
use App\Http\Controllers\Admin\KategoriController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\ProdukUserController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\User\PageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\User\CekResiController;
use App\Http\Controllers\User\OrderUserController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\Admin\AuthController as AdminAuth;
/*
|--------------------------------------------------------------------------
| Route untuk Admin
|--------------------------------------------------------------------------
*/
Route::get('admin/login', [AdminAuth::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminAuth::class, 'login']);
Route::post('admin/logout', [AdminAuth::class, 'logout'])->name('admin.logout');

Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
     Route::resource('/admin/produk', ProdukController::class);
          Route::resource('/admin/kategori', KategoriController::class);
          Route::get('/admin/dashboard', [OrderController::class, 'dashboard'])->name('admin.dashboard');
Route::resource('/admin/order', OrderController::class)->except(['show']);
Route::patch('/admin/order/{id}/approve', [OrderController::class, 'approve'])->name('order.approve');
Route::patch('/admin/order/{id}/reject', [OrderController::class, 'reject'])->name('order.reject');
Route::get('/admin/order/riwayat', [OrderController::class, 'riwayat'])->name('order.riwayat');
Route::get('/admin/order/{order}/payment', [\App\Http\Controllers\Admin\PaymentController::class, 'create'])->name('admin.payment.create');
Route::post('/admin/payment/store', [\App\Http\Controllers\Admin\PaymentController::class, 'store'])->name('admin.payment.store');
Route::put('/order/{order}', [OrderController::class, 'update'])->name('order.update');


     
});


/*
|--------------------------------------------------------------------------
| Route untuk User (breeze)
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/produk', [ProdukUserController::class, 'index'])->name('produk.user.index');
Route::get('/service', [PageController::class, 'service'])->name('user.service');
Route::get('/about', [PageController::class, 'about'])->name('user.about');
Route::get('/produk/{id}', [\App\Http\Controllers\User\ProdukUserController::class, 'show'])->name('produk.user.show');
Route::post('/order/store', [OrderUserController::class, 'store'])->name('order.store');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [OrderUserController::class, 'create'])->name('order.create');
Route::post('/checkout', [OrderUserController::class, 'store'])->name('order.store');
Route::get('/cek-resi', [CekResiController::class, 'form'])->name('cek-resi.form');
Route::post('/cek-resi', [CekResiController::class, 'cek'])->name('cek-resi.cek');

require __DIR__.'/auth.php'; // ← tetap panggil ini!
