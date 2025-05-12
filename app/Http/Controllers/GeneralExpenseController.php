<?php

namespace App\Http\Controllers;

use App\Models\GeneralExpenses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GeneralExpenseController extends Controller
{
    /**
     * Display a listing of expenses.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $expenses = GeneralExpenses::where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->paginate(10);
            
        $totalAmount = GeneralExpenses::where('user_id', Auth::id())->sum('amount');
        $categories = GeneralExpenses::distinct('category')->pluck('category');
        
        return view('expenses.index', compact('expenses', 'totalAmount', 'categories'));
    }

    /**
     * Show the form for creating a new expense.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = GeneralExpenses::distinct('category')->pluck('category');
        return view('expenses.create', compact('categories'));
    }

    /**
     * Store a newly created expense in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string|max:100',
            'date' => 'required|date',
        ]);

        GeneralExpenses::create([
            'user_id' => Auth::id(),
            'description' => $request->description,
            'amount' => $request->amount,
            'category' => $request->category,
            'date' => $request->date,
        ]);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense added successfully!');
    }

    /**
     * Display the specified expense.
     *
     * @param  \App\Models\GeneralExpense  $expense
     * @return \Illuminate\Http\Response
     */
    public function show(GeneralExpenses $expense)
    {
        // Check if the expense belongs to the authenticated user
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified expense.
     *
     * @param  \App\Models\GeneralExpense  $expense
     * @return \Illuminate\Http\Response
     */
    public function edit(GeneralExpenses $expense)
    {
        // Check if the expense belongs to the authenticated user
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $categories = GeneralExpenses::distinct('category')->pluck('category');
        return view('expenses.edit', compact('expense', 'categories'));
    }

    /**
     * Update the specified expense in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GeneralExpense  $expense
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GeneralExpenses $expense)
    {
        // Check if the expense belongs to the authenticated user
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string|max:100',
            'date' => 'required|date',
        ]);

        $expense->update([
            'description' => $request->description,
            'amount' => $request->amount,
            'category' => $request->category,
            'date' => $request->date,
        ]);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully!');
    }

    /**
     * Remove the specified expense from storage.
     *
     * @param  \App\Models\GeneralExpense  $expense
     * @return \Illuminate\Http\Response
     */
    public function destroy(GeneralExpenses $expense)
    {
        // Check if the expense belongs to the authenticated user
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully!');
    }
}
