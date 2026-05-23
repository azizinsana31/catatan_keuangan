<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/pemasukan', [IncomeController::class, 'index']);

Route::post('/pemasukan', [IncomeController::class, 'store']);

Route::delete('/pemasukan/{id}', [IncomeController::class, 'destroy']);

Route::get('/pengeluaran', [ExpenseController::class, 'index']);

Route::post('/pengeluaran', [ExpenseController::class, 'store']);

Route::delete('/pengeluaran/{id}', [ExpenseController::class, 'destroy']);
