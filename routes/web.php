<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('auth', 'verified')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pemasukan', [IncomeController::class, 'index']);
    Route::post('/pemasukan', [IncomeController::class, 'store']);
    Route::delete('/pemasukan/{id}', [IncomeController::class, 'destroy']);
    
    Route::get('/pengeluaran', [ExpenseController::class, 'index']);
    Route::post('/pengeluaran', [ExpenseController::class, 'store']);
    Route::delete('/pengeluaran/{id}', [ExpenseController::class, 'destroy']);
});

require __DIR__.'/auth.php';
