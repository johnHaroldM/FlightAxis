<?php

namespace App\Http\Controllers;

use App\Models\ExpenseMedia;
use App\Models\GeneralExpenses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Support\StoredFiles;

class GeneralExpenseController extends Controller
{
    /**
     * Display a listing of expenses.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    // Since this route is protected by admin middleware, we know user is admin
    $year = $request->input('year');
    $month = $request->input('month');
    
    // Get available years for the dropdown (all expenses for admin)
    $availableYears = GeneralExpenses::selectRaw('YEAR(date) as year')
        ->distinct()
        ->orderBy('year', 'desc')
        ->pluck('year');
    
    // Calculate total expenses for the current view (all expenses for admin)
    $baseQuery = GeneralExpenses::query();
    
    if ($year && $month) {
        // Show specific month expenses with media
        $baseQuery->whereYear('date', $year)
                 ->whereMonth('date', $month);
        
        $monthExpenses = $baseQuery->with(['media', 'user']) // Include user relationship for admin view
                                 ->orderBy('date', 'desc')
                                 ->paginate(10);
            
        $totalAmount = $baseQuery->sum('amount');
        
        return view('Expenses.index', compact('monthExpenses', 'totalAmount', 'availableYears'));
    } 
    elseif ($year) {
        // Show monthly summary for selected year (all expenses for admin)
        $monthlyExpenses = GeneralExpenses::selectRaw('MONTH(date) as month, COUNT(*) as count, SUM(amount) as total')
            ->whereYear('date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
            
        $totalAmount = GeneralExpenses::whereYear('date', $year)->sum('amount');
        
        return view('Expenses.index', compact('monthlyExpenses', 'totalAmount', 'availableYears'));
    }
    else {
        // Show yearly summary (all expenses for admin)
        $yearlyExpenses = GeneralExpenses::selectRaw('YEAR(date) as year, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->get();
            
        $totalAmount = GeneralExpenses::sum('amount');
        
        $categories = GeneralExpenses::distinct('category')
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
            'media.*' => 'nullable|file|max:10240|mimes:jpeg,jpg,png,gif,pdf,doc,docx,txt', // 10MB max per file
        ]);

        // Create the expense
        $expense = GeneralExpenses::create([
            'user_id' => Auth::id(),
            'description' => $request->description,
            'amount' => $request->amount,
            'category' => $request->category,
            'date' => $request->date,
        ]);

        // Handle media uploads
        if ($request->hasFile('media')) {
            $this->handleMediaUploads($request->file('media'), $expense);
        }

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
    // Load media and user relationship (user info useful for admin view)
    $expense->load(['media', 'user']);
    
    return view('Expenses.show', compact('expense'));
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
        
        $expense->load('media');
        $categories = GeneralExpenses::distinct('category')->pluck('category');
        return view('Expenses.edit', compact('expense', 'categories'));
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
            'media.*' => 'nullable|file|max:10240|mimes:jpeg,jpg,png,gif,pdf,doc,docx,txt',
        ]);

        $expense->update([
            'description' => $request->description,
            'amount' => $request->amount,
            'category' => $request->category,
            'date' => $request->date,
        ]);

        // Handle new media uploads
        if ($request->hasFile('media')) {
            $this->handleMediaUploads($request->file('media'), $expense);
        }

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
        
        // Delete associated media files
        foreach ($expense->media as $media) {
            StoredFiles::delete($media->file_path);
        }
        
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully!');
    }

    /**
     * Delete a specific media file
     *
     * @param  \App\Models\ExpenseMedia  $media
     * @return \Illuminate\Http\Response
     */
    public function deleteMedia(ExpenseMedia $media)
    {
        // Check if the media belongs to an expense owned by the authenticated user
        if ($media->expense->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file from storage
        StoredFiles::delete($media->file_path);

        // Delete database record
        $media->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Handle multiple media file uploads
     *
     * @param array $files
     * @param GeneralExpenses $expense
     */
    private function handleMediaUploads($files, GeneralExpenses $expense)
    {
        foreach ($files as $file) {
            if ($file->isValid()) {
                // Extension from the file's real content (validated), never the client-supplied name.
                $filename = time() . '_' . uniqid() . '.' . $file->extension();
                // Private disk: served only through the owner-checked expenses.media.view/download routes.
                $filePath = $file->storeAs('expense-media/' . Auth::id(), $filename, StoredFiles::DISK);
                
                ExpenseMedia::create([
                    'expense_id' => $expense->id,
                    'filename' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'file_path' => $filePath,
                ]);
            }
        }
    }
}