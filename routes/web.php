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
Route::patch('/ruang/patch', [RuangController::class, "update"])->name('ruang.update');
Route::delete('/ruang/delete', [RuangController::class, "delete"])->name('ruang.delete');

Route::get('/kategori', [KategoriController::class, "index"]);
Route::put('/kategori/put', [KategoriController::class, "create"]);
Route::patch('/kategori/patch', [KategoriController::class, "update"]);
Route::delete('/kategori/delete', [KategoriController::class, "delete"]);

Route::get('/pendanaan', [PendanaanController::class, 'index']);
Route::put('/pendanaan/put', [PendanaanController::class, 'create']);
Route::patch('/pendanaan/patch', [PendanaanController::class, 'update']);
Route::delete('/pendanaan/delete', [PendanaanController::class, 'delete']);

Route::get('/unit', [UnitController::class, "index"]);
Route::put('/unit/put', [UnitController::class, "create"]);

Route::get('/aset', [AsetController::class, "index"]);
