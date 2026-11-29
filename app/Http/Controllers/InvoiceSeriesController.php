<?php

namespace App\Http\Controllers;

use App\Models\InvoiceSeries;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InvoiceSeriesController extends Controller
{
    public function index()
    {
        $series = InvoiceSeries::where('year', date('Y'))
                              ->orderBy('is_active', 'desc')
                              ->orderBy('series')
                              ->get();
        return view('admin.invoice-series.index', compact('series'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'series' => 'required|string|max:10|unique:invoice_series,series,NULL,id,year,' . $request->year,
            'year' => 'required|integer|min:2020|max:2050'
        ], [
            'series.unique' => 'This series already exists for the specified year.'
        ]);

        // Deactivate other series for the same year if this is set as active
        if ($request->is_active) {
            InvoiceSeries::where('year', $request->year)
                        ->update(['is_active' => false]);
        }

        InvoiceSeries::create($request->all());
        
        return redirect()->back()->with('success', 'Invoice series created successfully!');
    }

    public function setActive(InvoiceSeries $series)
    {
        // Deactivate all series for the same year
        InvoiceSeries::where('year', $series->year)
                    ->update(['is_active' => false]);
        
        // Activate the selected series
        $series->update(['is_active' => true]);
        
        return redirect()->back()->with('success', 'Active series updated!');
    }

   public function reset(InvoiceSeries $series)
{
    try {
        // Optional: log that a reset attempt was made
        Log::info("Attempting to reset invoice series", ['series_id' => $series->id]);

        // Check if series can be reset (you might want to add business logic)
        if ($series->is_active && $series->hasBeenUsed()) {
            Log::warning("Resetting an active and used invoice series", [
                'series_id' => $series->id,
                'series' => $series->series,
                'year' => $series->year
            ]);
            // Add additional confirmation or validation if needed
        }

        $series->resetNumber();

        Log::info("Invoice series reset successfully", [
            'series_id' => $series->id,
            'series' => $series->series,
            'year' => $series->year
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Series reset successfully!',
            'current_number' => 0
        ]);
    } catch (\Exception $e) {
        Log::error("Error resetting invoice series", [
            'series_id' => $series->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'success' => false,
            'message' => $this->errorMessage($e, 'Error resetting series.')
        ], 500);
    }
}

    public function softDelete(InvoiceSeries $series)
    {
        try {
            // Prevent deletion of active series
            if ($series->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete an active series. Please deactivate it first.'
                ], 422);
            }

            // Check if series can be deleted
            if (!$series->canBeDeleted()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This series cannot be deleted as it may be in use.'
                ], 422);
            }

            $series->delete(); // Soft delete
            
            return response()->json([
                'success' => true,
                'message' => 'Series moved to trash successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $this->errorMessage($e, 'Error deleting series.')
            ], 500);
        }
    }

    public function restore($id)
    {
        try {
            $series = InvoiceSeries::withTrashed()->findOrFail($id);
            
            // Check for conflicts before restoring
            $existingActive = InvoiceSeries::where('year', $series->year)
                                         ->where('series', $series->series)
                                         ->whereNull('deleted_at')
                                         ->exists();
            
            if ($existingActive) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot restore: A series with the same code already exists for this year.'
                ], 422);
            }

            $series->restore();
            
            return response()->json([
                'success' => true,
                'message' => 'Series restored successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $this->errorMessage($e, 'Error restoring series.')
            ], 500);
        }
    }

    public function forceDelete($id)
    {
        try {
            $series = InvoiceSeries::withTrashed()->findOrFail($id);
            
            // Add additional checks for permanent deletion
            if ($series->hasBeenUsed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot permanently delete a series that has been used. Consider soft deletion instead.'
                ], 422);
            }

            $seriesCode = $series->series;
            $series->forceDelete(); // Permanent delete
            
            return response()->json([
                'success' => true,
                'message' => "Series '{$seriesCode}' permanently deleted!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $this->errorMessage($e, 'Error permanently deleting series.')
            ], 500);
        }
    }

    public function trashed()
    {
        $trashedSeries = InvoiceSeries::onlyTrashed()
                                     ->where('year', date('Y'))
                                     ->orderBy('deleted_at', 'desc')
                                     ->get();
        
        return view('admin.invoice-series.trashed', compact('trashedSeries'));
    }

    public function emptyTrash()
    {
        try {
            // Only permanently delete unused series (current_number = 0)
            $deletedCount = InvoiceSeries::onlyTrashed()
                                        ->where('year', date('Y'))
                                        ->where('current_number', 0)
                                        ->forceDelete();
            
            return response()->json([
                'success' => true,
                'message' => "Successfully deleted {$deletedCount} unused series permanently!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $this->errorMessage($e, 'Error emptying trash.')
            ], 500);
        }
    }
}