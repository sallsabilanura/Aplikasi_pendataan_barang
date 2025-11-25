<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::get('suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
Route::post('suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
Route::get('suppliers/{id}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
Route::put('suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');
Route::delete('suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

Route::get('cabangs', [CabangController::class, 'index'])->name('cabangs.index');
Route::get('cabangs/create', [CabangController::class, 'create'])->name('cabangs.create');
Route::post('cabangs', [CabangController::class, 'store'])->name('cabangs.store');
Route::get('cabangs/{id}/edit', [CabangController::class, 'edit'])->name('cabangs.edit');
Route::put('cabangs/{id}', [CabangController::class, 'update'])->name('cabangs.update');
Route::delete('cabangs/{id}', [CabangController::class, 'destroy'])->name('cabangs.destroy');

Route::get('barang_masuks', [BarangMasukController::class, 'index'])->name('barang_masuks.index');
Route::get('barang_masuks/create', [BarangMasukController::class, 'create'])->name('barang_masuks.create');
Route::post('barang_masuks', [BarangMasukController::class, 'store'])->name('barang_masuks.store');
Route::get('barang_masuks/{id}/edit', [BarangMasukController::class, 'edit'])->name('barang_masuks.edit');
Route::put('barang_masuks/{id}', [BarangMasukController::class, 'update'])->name('barang_masuks.update');
Route::delete('barang_masuks/{id}', [BarangMasukController::class, 'destroy'])->name('barang_masuks.destroy');

Route::get('products', [ProductsController::class, 'index'])->name('products.index');
Route::get('products/create', [ProductsController::class, 'create'])->name('products.create');
Route::post('products', [ProductsController::class, 'store'])->name('products.store');
Route::get('products/{id}/edit', [ProductsController::class, 'edit'])->name('products.edit');
Route::put('products/{id}', [ProductsController::class, 'update'])->name('products.update');
Route::delete('products/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');
Route::post('/products/{id}/updateStock', [ProductsController::class, 'updateStock'])->name('products.updateStock');

use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

Route::get('products/export', function () {
    return Excel::download(new ProductsExport, 'products.xlsx');
})->name('products.export');

Route::get('barang_keluars', [BarangKeluarController::class, 'index'])->name('barang_keluars.index');
Route::get('barang_keluars/create', [BarangKeluarController::class, 'create'])->name('barang_keluars.create');
Route::post('barang_keluars', [BarangKeluarController::class, 'store'])->name('barang_keluars.store');
Route::get('barang_keluars/{id}/edit', [BarangKeluarController::class, 'edit'])->name('barang_keluars.edit');
Route::put('barang_keluars/{id}', [BarangKeluarController::class, 'update'])->name('barang_keluars.update');
Route::delete('barang_keluars/{id}', [BarangKeluarController::class, 'destroy'])->name('barang_keluars.destroy');
Route::post('/barang_keluars/destroy_all', [BarangKeluarController::class, 'destroyAll'])->name('barang_keluars.destroy_all');


Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// routes/web.php
Route::get('product_cabang', [ProductsController::class, 'index_cabang'])->name('product.index_cabang');
