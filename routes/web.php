<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Income_controller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pemasukan', [Income_controller::class, 'index']);
