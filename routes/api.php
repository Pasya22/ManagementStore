<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierManagementController;
use Illuminate\Support\Facades\Route;

// ✅ AUTH ROUTES (tanpa throttle)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/me', [AuthController::class, 'me']);

// ✅ CRUD ROUTES
Route::get('/barang', [CashierManagementController::class, 'getBarang']);
Route::post('/barang', [CashierManagementController::class, 'storeBarang']);
Route::post('/barang/{id}', [CashierManagementController::class, 'updateBarang']);
Route::delete('/barang/{id}', [CashierManagementController::class, 'deleteBarang']);

Route::get('/kategori', [CashierManagementController::class, 'getKategori']);
Route::post('/kategori', [CashierManagementController::class, 'storeKategori']);
Route::put('/kategori/{id}', [CashierManagementController::class, 'updateKategori']);
Route::delete('/kategori/{id}', [CashierManagementController::class, 'deleteKategori']);

Route::get('/diskon', [CashierManagementController::class, 'getDiskon']);
Route::post('/diskon', [CashierManagementController::class, 'storeDiskon']);
Route::put('/diskon/{id}', [CashierManagementController::class, 'updateDiskon']);
Route::delete('/diskon/{id}', [CashierManagementController::class, 'deleteDiskon']);

Route::get('/pembayaran', [CashierManagementController::class, 'getPembayaran']);
Route::post('/pembayaran', [CashierManagementController::class, 'storePembayaran']);
Route::delete('/pembayaran/{id}', [CashierManagementController::class, 'deletePembayaran']);

Route::get('/user/{id}', [CashierManagementController::class, 'getUser']);
Route::put('/user/{id}', [CashierManagementController::class, 'updateProfil']);
Route::post('/user/{id}/photo', [CashierManagementController::class, 'updatePhoto']);
