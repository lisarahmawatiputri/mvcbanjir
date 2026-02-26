<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test-laporan', function () {
    $laporans = \App\Models\Laporan::all();
    
    if ($laporans->isEmpty()) {
        return "Tabel laporans ada, tapi masih kosong (0 data). Aman!";
    }
    
    return $laporans;  // atau dd($laporans);
});

use App\Http\Controllers\DashboardController;


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



use App\Http\Controllers\LaporanController;

// Route resource (otomatis buat index, create, store, show, edit, update, destroy)
Route::resource('laporan', LaporanController::class)->names([
    'index'   => 'laporan.index',
    'create'  => 'laporan.create',
    'store'   => 'laporan.store',
    'show'    => 'laporan.show',
    'edit'    => 'laporan.edit',
    'update'  => 'laporan.update',
    'destroy' => 'laporan.destroy',
]);

// Atau kalau mau minimalis dulu (cukup index + create + store):
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/create', [LaporanController::class, 'create'])->name('laporan.create');
Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
Route::get('/laporan/{laporan}/edit', [LaporanController::class, 'edit'])->name('laporan.edit');
Route::put('/laporan/{laporan}', [LaporanController::class, 'update'])->name('laporan.update');
