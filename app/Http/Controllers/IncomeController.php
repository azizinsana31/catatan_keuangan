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

    public function store(Request $request){
        $request->validate([
            'amount' => 'required',    
            'source' => 'required|string|max:100', 
        ]);

        Income::create([
            'amount' => $request->amount,
            'source' => $request->source
        ]);

        return redirect('/pemasukan');
    }

    public function destroy($id){
        $income = Income::findOrFail($id);
        $income->delete();
        
        return redirect('/pemasukan');
    }
}
