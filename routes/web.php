<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontrakController;

Route::get('/', [KontrakController::class, 'index'])->name('kontrak.index');
Route::get('/kontrak/create', [KontrakController::class, 'create'])->name('kontrak.create');
Route::post('/kontrak', [KontrakController::class, 'store'])->name('kontrak.store');
Route::get('/kontrak/{kontrak_no}', [KontrakController::class, 'show'])->name('kontrak.show');

Route::post('/kontrak/{kontrak_no}/angsuran/{id}/toggle', [KontrakController::class, 'toggleAngsuran'])
    ->name('angsuran.toggle');