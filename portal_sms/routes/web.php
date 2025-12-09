<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;  
use App\Http\Controllers\DasboardController;  
use App\Http\Controllers\DestinatarioController;  
use App\Http\Controllers\EnvioSMSController;  

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login/do', [AuthController::class, 'store'])->name('login.do');
Route::middleware('auth')->prefix('portal')->group(function () {
    Route::get('/', [DasboardController::class, 'index'])->name('dashboard')->middleware('auth');
    Route::post('/importar-excel', [DestinatarioController::class, 'store'])->name('importar.excel');
    Route::get('/enviar', [EnvioSMSController::class, 'store'])->name('importar.excel');
});
