<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index(){
        $expenses = Expense::all();

        return view('pengeluaran.index', compact('expenses'));
    }

    public function store(Request $request){
        $request->validate([
            'amount' => 'required',
            'used_for' => 'required|string|max:100'
        ]);

        Expense::create([
            'amount' => $request->amount,
            'used_for' => $request->used_for,
        ]);

        return redirect('/pengeluaran');
    }

    public function destroy($id){
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect('/pengeluaran');
    }
}
