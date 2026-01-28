<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [LoginController::class, 'index']);
Route::post('/loginwebsite', [LoginController::class, 'login']);
Route::post('/logoutwebsite', [LoginController::class, 'logout']);
Route::middleware(['Admin'])->group(function () {
    Route::resource('/keuangan', TransaksiController::class);
    Route::resource('/kategori', KategoriController::class);
    Route::resource('/profile', ProfileController::class);
});
