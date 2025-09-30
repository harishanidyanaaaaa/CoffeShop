<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\Landing;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Models\Kategori;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/Home', [Landing::class, 'index'])->name('Home');



    Route::get('/User', [UserController::class, 'index'])->name('User-Index');
    Route::post('/User-Store', [UserController::class, 'store'])->name('User-Store');
    Route::put('/User-Update/{id}', [UserController::class, 'update'])->name('User-Update');
    Route::delete('/User-Delete/{id}', [UserController::class, 'destroy'])->name('User-Delete');
})->middleware(['auth', 'verified'])->name('User');




Route::middleware('auth')->group(function () {
    Route::get('/Kategori', [KategoriController::class, 'index'])->name('Kategori-Index');
    Route::post('/Kategori-Store', [KategoriController::class, 'store'])->name('Kategori-Store');
    Route::put('/Kategori-Update/{id}', [KategoriController::class, 'update'])->name('Kategori-Update');
    Route::delete('/Kategori-Delete/{id}', [KategoriController::class, 'destroy'])->name('Kategori-Delete');
})->middleware(['auth', 'verified'])->name('Kategori');


Route::middleware('auth')->group(function () {
    Route::get('/Role', [RoleController::class, 'index'])->name('Role-Index');
    Route::post('/Role-Store', [RoleController::class, 'store'])->name('Role-Store');
    Route::put('/Role-Update/{id}', [RoleController::class, 'update'])->name('Role-Update');
    Route::delete('/Role-Delete/{id}', [RoleController::class, 'destroy'])->name('Role-Delete');
})->middleware(['auth', 'verified'])->name('Role');


Route::middleware('auth')->group(function () {
    Route::get('/Role', [RoleController::class, 'index'])->name('Role-Index');
    Route::post('/Role-Store', [RoleController::class, 'store'])->name('Role-Store');
    Route::put('/Role-Update/{id}', [RoleController::class, 'update'])->name('Role-Update');
    Route::delete('/Role-Delete/{id}', [RoleController::class, 'destroy'])->name('Role-Delete');
})->middleware(['auth', 'verified'])->name('Role');




Route::middleware('auth')->group(function () {
    Route::get('/Menu', [MenuController::class, 'index'])->name('Menu-Index');
    Route::post('/Menu-Store', [MenuController::class, 'store'])->name('Menu-Store');
    Route::put('/Menu-Update/{id}', [MenuController::class, 'update'])->name('Menu-Update');
    Route::delete('/Menu-Delete/{id}', [MenuController::class, 'destroy'])->name('Menu-Delete');
    Route::get('/get-menus', [MenuController::class, 'getMenus']);
    Route::get('/get-menu-details/{id}', [MenuController::class, 'getMenuDetails']);
})->middleware(['auth', 'verified'])->name('Menu');

Route::middleware('auth')->group(function () {
    Route::get('/Transaksi', [TransaksiController::class, 'index'])->name('Transaksi-Index');
    Route::post('/Transaksi-Store', [TransaksiController::class, 'store'])->name('Transaksi-Store');
    Route::get('/transaksi/detail/{createdAt}', [TransaksiController::class, 'detail'])->name('transaksi.detail');
    Route::post('/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::put('/Transaksi-Update/{id}', [TransaksiController::class, 'update'])->name('Transaksi-Update');
    Route::delete('/Transaksi-Delete/{id}', [TransaksiController::class, 'destroy'])->name('Transaksi-Delete');

})->middleware(['auth', 'verified'])->name('Transaksi');



Route::middleware('auth')->group(function () {
    Route::get('/Order', [OrderController::class, 'index'])->name('Order-Index');
    Route::get('/order/create', [OrderController::class, 'create'])->name('order.create');
    Route::put('/order-process/{id}', [OrderController::class, 'process'])->name('Order-Process');
    Route::put('/order-selesai/{id}', [OrderController::class, 'selesai'])->name('Order-Selesai');
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
    Route::put('/Order-Update/{id}', [OrderController::class, 'update'])->name('Order-Update');
    Route::delete('/Order-Delete/{id}', [OrderController::class, 'destroy'])->name('Order-Delete');
})->middleware(['auth', 'verified'])->name('Order');

Route::middleware('auth')->group(function () {
    Route::get('/Antrian', [AntrianController::class, 'index'])->name('Antrian-Index');
    Route::post('/Antrian-Store', [AntrianController::class, 'store'])->name('Antrian-Store');
    Route::put('/Antrian-Update/{id}', [AntrianController::class, 'update'])->name('Antrian-Update');
    Route::delete('/Antrian-Delete/{id}', [AntrianController::class, 'destroy'])->name('Antrian-Delete');
    Route::post('/process-queue', [OrderController::class, 'processQueue'])->name('process.queue');
    // Route::get('/process-refresh', [OrderController::class, 'refreshProcess'])->name('process.refresh');

})->middleware(['auth', 'verified'])->name('Menu');

require __DIR__ . '/auth.php';
