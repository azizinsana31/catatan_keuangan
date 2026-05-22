<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;

class IncomeController extends Controller
{
    public function index(){
        $incomes = Income::all();

        return view('pemasukan.index', compact('incomes'));
    }
}
