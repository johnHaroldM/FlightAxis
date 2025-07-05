<?php

namespace App\Http\Controllers;

use App\Models\GeneralExpenses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GeneralExpenseController extends Controller
{
    /**
     * Display a listing of expenses.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        
        // Get available years for the dropdown
        $availableYears = GeneralExpenses::where('user_id', Auth::id())
            ->selectRaw('YEAR(date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        
        // Calculate total expenses for the current view
        $baseQuery = GeneralExpenses::where('user_id', Auth::id());
        
        if ($year && $month) {
            // Show specific month expenses
            $baseQuery->whereYear('date', $year)
                     ->whereMonth('date', $month);
            
            $monthExpenses = $baseQuery->orderBy('date', 'desc')
                                     ->paginate(10);
                
            $totalAmount = $baseQuery->sum('amount');
            
            return view('Expenses.index', compact('monthExpenses', 'totalAmount', 'availableYears'));
        } 
        elseif ($year) {
            // Show monthly summary for selected year
            $monthlyExpenses = GeneralExpenses::where('user_id', Auth::id())
                ->selectRaw('MONTH(date) as month, COUNT(*) as count, SUM(amount) as total')
                ->whereYear('date', $year)
                ->groupBy('month')
                ->orderBy('month')
                ->get();
                
            $totalAmount = GeneralExpenses::where('user_id', Auth::id())
                ->whereYear('date', $year)
                ->sum('amount');
            
            return view('Expenses.index', compact('monthlyExpenses', 'totalAmount', 'availableYears'));
        }
        else {
            // Show yearly summary
            $yearlyExpenses = GeneralExpenses::where('user_id', Auth::id())
                ->selectRaw('YEAR(date) as year, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('year')
                ->orderBy('year', 'desc')
                ->get();
                
            $totalAmount = GeneralExpenses::where('user_id', Auth::id())
                ->sum('amount');
            
            $categories = GeneralExpenses::where('user_id', Auth::id())
                ->distinct('category')
                ->pluck('category');
            
            return view('Expenses.index', compact('yearlyExpenses', 'totalAmount', 'availableYears', 'categories'));
        }
    }

    /**
     * Show the form for creating a new expense.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = GeneralExpenses::distinct('category')->pluck('category');
        return view('Expenses.create', compact('categories'));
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
     * @param  \App\Models\GeneralExpenses  $expense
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
     * @param  \App\Models\GeneralExpenses  $expense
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
     * @param  \App\Models\GeneralExpenses  $expense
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
     * @param  \App\Models\GeneralExpenses  $expense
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