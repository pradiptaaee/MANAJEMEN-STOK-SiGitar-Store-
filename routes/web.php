<?php
use App\Http\Controllers\admin\KategoriController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\admin\PageController;
use App\Http\Controllers\admin\PenjualanController;
use App\Http\Controllers\admin\ProdukController;
use App\Http\Controllers\admin\UserController;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;



Route::get('login', [LoginController::class, 'login'])->name('login');
Route::post('login', [LoginController::class, 'loginAction'])->name('login.action');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');
Route::get('password', [LoginController::class, 'password'])->name('user.password');
Route::post('password', [LoginController::class, 'passwordAction'])->name('user.password.action');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [PageController::class, 'index'])->name('dashboard');
    Route::resource('produk', ProdukController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('penjualan', PenjualanController::class);
    Route::resource('user', UserController::class);
});


// Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');


// // Menampilkan form edit
// Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
// Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');

// // Memperbarui data
// Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');

// Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
// Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
// Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
// Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');


// Route::get('user', [UserController::class, 'index'])->name('user.index');
