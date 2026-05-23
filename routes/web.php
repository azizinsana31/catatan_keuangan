<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pemasukan', [IncomeController::class, 'index']);

Route::post('/pemasukan', [IncomeController::class, 'store']);

Route::delete('/pemasukan/{id}', [IncomeController::class, 'destroy']);
