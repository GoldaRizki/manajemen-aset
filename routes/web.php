<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\LokasiController;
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

Route::get('/lokasi', [LokasiController::class, "index"]);
Route::put('/lokasi/put', [LokasiController::class, "create"]);
Route::patch('/lokasi/patch', [LokasiController::class, "update"]);
Route::delete('/lokasi/delete', [LokasiController::class, "delete"]);


Route::get('/aset', [AsetController::class, "index"]);
