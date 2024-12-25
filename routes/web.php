<?php

use App\Http\Controllers\CVController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\M4Controller;
use App\Http\Controllers\M5Controller;
use App\Http\Controllers\Maju4Controller;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// Route::get('kategori', [KategoriController::class, 'index'])->name('kategori.index');

Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');


// Menampilkan form edit
Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');

// Memperbarui data
Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');

Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');

Route::middleware('auth')->group(function () {
    Route::get('logout', [UserController::class, 'logout'])->name('user.logout');
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::resource('produk', ProdukController::class);
    Route::resource('kategori', KategoriController::class);
    Route::get('user', [UserController::class, 'index'])->name('user.index');
});

Route::get('login', [UserController::class, 'login'])->name('login');
Route::post('login', [UserController::class, 'loginAction'])->name('user.login.action');
Route::get('user', [UserController::class, 'index'])->name('user.index');

// Route::get('m5/lat2', [M5Controller::class, 'lat2']);
// Route::post('m5/lat2_action', [M5Controller::class, 'lat2_action'])->name('m5.lat2.action');
// Route::get('m5/lat1', [M5Controller::class, 'lat1']);
// Route::get('m4/lat1', [M4Controller::class, 'lat1']);
// Route::get('m4/lat2',[M4Controller::class, 'lat2'] );
// Route::get('m4/lat3',[M4Controller::class, 'lat3'] );
// Route::get('m4/lat4',[M4Controller::class, 'lat4'] );
// Route::get('m4/identitas',[M4Controller::class, 'identitas'] ) 
// ->name('m4.identitas');
// Route::get('m4/pendidikan',[M4Controller::class, 'pendidikan'] )
// ->name('m4.pendidikan');
// Route::get('m4/skill',[M4Controller::class, 'skill'] )
// ->name('m4.skill');
// Route::get('maju4c', [Maju4Controller::class, 'maju4c'])
//     ->name('maju4c');
// Route::get('identitas', [CVController::class, 'identitas'])
//     ->name('identitas');
//     Route::get('pendidikan', [CVController::class, 'pendidikan'])
//     ->name('pendidikan');

// Route::get('/greeting', function () {
//     return 'Hello World';
// });

// Route::get('/tampil/{nama}', function ($nama) {
//     return 'Hai, nama saya '. $nama;
// });

// Route::get('/tampil/{nama}/{alamat?}', function ($nama,$alamat = '') {
//     return 'Hai, nama saya '. $nama . ' alamat saya di '. $alamat;
// });

// Route::get('/halaman1/', function () {
//     $url = route('halaman2');
//     return '<a href="' . $url . '">Klik di sini untuk ke halaman 2</a>';
// });

// Route::get('/halaman2/', function () {
//     return 'Ini adalah halaman 2';
// })->name ('halaman2');

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::view('/profil', 'profil');

// Route::get('/maju4b/{nama}/{harga?}', function ($nama,$harga = '') {
//     return 'Hai, barang ini namanya '. $nama . ' harganya '. $harga;
// });