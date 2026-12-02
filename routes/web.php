<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PendanaanController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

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

Route::get('/ruang', [RuangController::class, "index"])->name('ruang.get');
Route::put('/ruang/put', [RuangController::class, "create"])->name('ruang.put');
Route::patch('/ruang/patch', [RuangController::class, "update"])->name('ruang.patch');
Route::delete('/ruang/delete', [RuangController::class, "delete"])->name('ruang.delete');

Route::get('/kategori', [KategoriController::class, "index"])->name('kategori.get');
Route::put('/kategori/put', [KategoriController::class, "create"])->name('kategori.put');
Route::patch('/kategori/patch', [KategoriController::class, "update"])->name('kategori.patch');
Route::delete('/kategori/delete', [KategoriController::class, "delete"])->name('kategori.delete');

Route::get('/pendanaan', [PendanaanController::class, 'index'])->name('pendanaan.get');
Route::put('/pendanaan/put', [PendanaanController::class, 'create'])->name('pendanaan.put');
Route::patch('/pendanaan/patch', [PendanaanController::class, 'update'])->name('pendanaan.patch');
Route::delete('/pendanaan/delete', [PendanaanController::class, 'delete'])->name('pendanaan.delete');

Route::get('/unit', [UnitController::class, "index"])->name('unit.get');
Route::put('/unit/put', [UnitController::class, "create"])->name('unit.put');
Route::patch('/unit/patch', [UnitController::class, "update"])->name('unit.patch');
Route::delete('/unit/delete', [UnitController::class, "delete"])->name('unit.delete');

Route::get('/aset', [AsetController::class, "index"]);
