<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| HALAMAN UMUM
|--------------------------------------------------------------------------
*/

// halaman utama
Route::get('/', function () {
    return view('index');
});

// halaman syarat
Route::get('/syarat', function () {
    return view('syarat');
});

// cek status berkas (public)
Route::get('/cek', [BerkasController::class, 'cek']);

/*
|--------------------------------------------------------------------------
| AUTH ADMIN
|--------------------------------------------------------------------------
*/

// login
Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'loginProcess']);

// logout
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN AREA (HARUS LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('cekLogin')->group(function () {

    // dashboard admin
    Route::get('/admin', [BerkasController::class, 'index']);

    // CRUD berkas
    Route::post('/berkas', [BerkasController::class, 'store']);
    Route::delete('/berkas/{id}', [BerkasController::class, 'destroy']);

});