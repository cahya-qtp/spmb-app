<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/profil', [HomeController::class, 'profil']);
Route::get('/informasi', [HomeController::class, 'informasi']);
Route::get('/pendaftaran', [HomeController::class, 'pendaftaran']);
Route::post('/pendaftaran', [HomeController::class, 'store']);

Route::get('/akun', [HomeController::class, 'list_akun']);
Route::get('/akun/{id}', [HomeController::class, 'edit_akun']);
Route::put('/akun/{id}', [HomeController::class, 'update_akun']);
Route::delete('/akun/{id}', [HomeController::class, 'destroy']);
