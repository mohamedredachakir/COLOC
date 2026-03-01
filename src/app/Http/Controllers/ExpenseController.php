<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;


class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expenses = Expense::all();
        return view('expense.index', compact('expenses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $expenses = Expense::all();
        return view('expense.create', compact('expenses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'colocation_id' => 'required',
            'category_id' => 'required',
            'user_id' => 'required',
            'amount' => 'required',
            
        ]);
        Expense::create([
            'name' => $request->name,
            'colocation_id' => $request->colocation_id,
            'category_id' => $request->category_id,
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'expense_date' => now(),
        ]);

        $rowMembers = ColocationUser::where('colocation_id', $request->colocation_id)->count();
        $amount = $request->amount / $rowMembers;
        ColocationUser::where('colocation_id', $request->colocation_id)->update([
            'amount' => ColocationUser::where('colocation_id', $request->colocation_id)->amount() - $amount,
        ]);

        
        return redirect()->route('expense.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $expense = Expense::findOrFail($id);
        return view('expense.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $expense = Expense::findOrFail($id);
        return view('expense.edit', compact('expense'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'colocation_id' => 'required',
            'category_id' => 'required',
            'user_id' => 'required',
            'amount' => 'required',
        ]);
        $expense = Expense::findOrFail($id);
        $expense->update([
            'name' => $request->name,
            'colocation_id' => $request->colocation_id,
            'category_id' => $request->category_id,
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'expense_date' => now(),
        ]);
        return redirect()->route('expense.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();
        return redirect()->route('expense.index');
    }
}
