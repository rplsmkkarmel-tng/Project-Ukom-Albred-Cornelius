<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\anggotaController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('data_buku', [BukuController::class, 'index']);

Route::get('/input_buku', [BukuController::class, 'create']);
Route::post('/simpan_buku', [BukuController::class, 'store']);
Route::get('/edit_buku/{id_buku}', [BukuController::class, 'edit']);
Route::put('/update_buku/{id_buku}', [BukuController::class, 'update']);
Route::delete('/hapus_buku/{id_buku}', [BukuController::class, 'destroy']);

route::get('/lihat_anggota', [anggotaController::class, 'index']);
route::get('/tambah_anggota', [anggotaController::class, 'create']);
route::post('/simpan_anggota', [anggotaController::class, 'store']);
route::delete('/hapus_anggota/{id_anggota}', [anggotaController::class, 'destroy']);
route::put('/update_data_anggota/{id_anggota}', [anggotaController::class, 'update']);
route::get('/edit_data_anggota/{id_anggota}', [anggotaController::class, 'edit']);
