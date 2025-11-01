<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class InvoiceSeries extends Model
{
    use SoftDeletes;

    protected $fillable = ['series', 'current_number', 'year', 'is_active'];
    protected $dates = ['deleted_at'];
    protected $casts = [
        'is_active' => 'boolean',
        'current_number' => 'integer',
        'year' => 'integer'
    ];

    /**
     * Get the next available invoice number by checking actual database usage
     */
   

    /**
     * Check if a specific invoice number is already used
     * You'll need to modify this to check your actual invoices table
     */
public static function isInvoiceNumberUsed($series, $number, $year)
{
    // Create both possible formats
    $formattedWithDashes = $series . '-' . str_pad($number, 4, '0', STR_PAD_LEFT) . '-' . $year;
    $formattedWithoutDashes = $series . str_pad($number, 3, '0', STR_PAD_LEFT) . $year;
    
    Log::info("Checking if invoice number is used", [
        'series' => $series,
        'number' => $number,
        'year' => $year,
        'checking_formats' => [
            'with_dashes' => $formattedWithDashes,
            'without_dashes' => $formattedWithoutDashes
        ]
    ]);
    
    // Check if either format exists in the invoice_no column
    $exists = DB::table('invoices')
        ->where(function ($query) use ($formattedWithDashes, $formattedWithoutDashes) {
            $query->where('invoice_no', $formattedWithDashes)
                  ->orWhere('invoice_no', $formattedWithoutDashes);
        })
        ->exists();
    
    Log::info("Invoice number check result", [
        'exists' => $exists,
        'formats_checked' => [$formattedWithDashes, $formattedWithoutDashes]
    ]);
    
    return $exists;
}



    /**
     * Preview what the next number would be WITHOUT reserving it
     */
   public static function previewNextNumber($series = null, $year = null)
{
    $year = $year ?: date('Y');
    $series = $series ?: self::getActiveSeries($year); // Pass year to getActiveSeries
    
    // Only READ from database, don't create anything
    $invoiceSeries = self::where('series', $series)
                        ->where('year', $year)
                        ->first();
    
    // If series doesn't exist yet, start from 1
    $currentNumber = $invoiceSeries ? $invoiceSeries->current_number : 0;
    $candidateNumber = $currentNumber + 1;
    
    // Check if this number is available
    while (self::isInvoiceNumberUsed($series, $candidateNumber, $year)) {
        $candidateNumber++;
        
        // Safety check
        if ($candidateNumber > $currentNumber + 100) {
            break;
        }
    }
    
    return [
        'series' => $series,
        'number' => $candidateNumber,
        'year' => $year,
        'formatted' => $series . '-' . str_pad($candidateNumber, 4, '0', STR_PAD_LEFT) . '-' . $year,
        'series_id' => $invoiceSeries ? $invoiceSeries->id : null
    ];
}

    /**
     * @deprecated Use getNextAvailableNumber() instead
     */
 public static function getNextAvailableNumber($series = null, $year = null)
{
    $year = $year ?: date('Y');
    $series = $series ?: self::getActiveSeries();
    
    return DB::transaction(function () use ($series, $year) {
        try {
            // Get or create the invoice series
            $invoiceSeries = self::firstOrCreate(
                ['series' => $series, 'year' => $year],
                ['current_number' => 1, 'is_active' => true]  // Start from 1, not 0
            );
            
            // Lock the row to prevent race conditions
            $invoiceSeries = self::where('series', $series)
                ->where('year', $year)
                ->lockForUpdate()
                ->first();
            
            // IMPORTANT: First, find the highest actually used number in the database
            $highestUsedNumber = self::findHighestUsedNumber($series, $year);
            
            Log::info("Found highest used number", [
                'series' => $series,
                'year' => $year,
                'highest_used' => $highestUsedNumber,
                'current_in_series_table' => $invoiceSeries->current_number
            ]);
            
            // Start from current_number, but ensure it's at least 1
            $candidateNumber = max($invoiceSeries->current_number, 1);
            
            Log::info("Starting to check for available invoice number", [
                'series' => $series,
                'year' => $year,
                'starting_from' => $candidateNumber,
                'current_number_in_series' => $invoiceSeries->current_number
            ]);
            
            // Check if the current number is available
            if (!self::isInvoiceNumberUsed($series, $candidateNumber, $year)) {
                // Current number is available! Use it without incrementing
                Log::info("Current number is available, using it", [
                    'number' => $candidateNumber,
                    'formatted' => $series . str_pad($candidateNumber, 3, '0', STR_PAD_LEFT) . $year
                ]);
                
                // Don't update current_number - keep it the same for next time
                $finalNumber = $candidateNumber;
            } else {
                // Current number is used, find the next available
                Log::info("Current number is used, searching for next available", [
                    'used_number' => $candidateNumber
                ]);
                
                $candidateNumber++;
                
                // Keep checking until we find an available number
                while (self::isInvoiceNumberUsed($series, $candidateNumber, $year)) {
                    Log::info("Invoice number already used", [
                        'number' => $candidateNumber,
                        'formatted' => $series . str_pad($candidateNumber, 3, '0', STR_PAD_LEFT) . $year
                    ]);
                    
                    $candidateNumber++;
                    
                    // Safety check to prevent infinite loops
                    if ($candidateNumber > max($invoiceSeries->current_number, $highestUsedNumber) + 1000) {
                        throw new \Exception("Too many invoice numbers checked. Possible infinite loop detected.");
                    }
                }
                
                // Update current_number to the number we found
                $invoiceSeries->update(['current_number' => $candidateNumber]);
                $finalNumber = $candidateNumber;
            }
            
            Log::info("Next available invoice number found", [
                'series' => $series,
                'year' => $year,
                'number' => $finalNumber,
                'formatted' => $series . str_pad($finalNumber, 3, '0', STR_PAD_LEFT) . $year,
                'series_current_number_after' => $invoiceSeries->fresh()->current_number
            ]);
            
            return [
                'series' => $series,
                'number' => $finalNumber,
                'year' => $year,
                'formatted' => $series . str_pad($finalNumber, 3, '0', STR_PAD_LEFT) . $year,
                'series_id' => $invoiceSeries->id
            ];
        } catch (\Exception $e) {
            Log::error("Error getting next available invoice number", [
                'series' => $series,
                'year' => $year,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    });
}
/**
 * Find the highest actually used number for a series/year combination
 */
public static function findHighestUsedNumber($series, $year)
{
    // Get all invoices that match this series and year pattern
    $patternWithDashes = $series . '-____-' . $year;
    $patternWithoutDashes = $series . '___' . $year;
    
    $invoices = DB::table('invoices')
                 ->where(function ($query) use ($patternWithDashes, $patternWithoutDashes) {
                     $query->where('invoice_no', 'LIKE', str_replace('____', '%', $patternWithDashes))
                           ->orWhere('invoice_no', 'LIKE', str_replace('___', '%', $patternWithoutDashes));
                 })
                 ->pluck('invoice_no');
    
    $highestUsed = 0;
    foreach ($invoices as $invoiceNo) {
        $number = 0;
        
        // Check if it's the dashed format (F-0001-2025)
        if (strpos($invoiceNo, '-') !== false) {
            $parts = explode('-', $invoiceNo);
            if (count($parts) >= 3) {
                $number = (int) $parts[1];
            }
        } else {
            // Handle format like F0012025
            if (preg_match('/^' . preg_quote($series) . '(\d{3})' . preg_quote($year) . '$/', $invoiceNo, $matches)) {
                $number = (int) $matches[1];
            }
        }
        
        $highestUsed = max($highestUsed, $number);
    }
    
    Log::info("Highest used number calculation", [
        'series' => $series,
        'year' => $year,
        'invoices_found' => $invoices->toArray(),
        'highest_used' => $highestUsed
    ]);
    
    return $highestUsed;
}

    /**
     * Force increment the current_number (useful for manual adjustments)
     */
    public static function forceIncrementSeries($series = null, $year = null)
    {
        $year = $year ?: date('Y');
        $series = $series ?: self::getActiveSeries();

        return DB::transaction(function () use ($series, $year) {
            $invoiceSeries = self::where('series', $series)
                               ->where('year', $year)
                               ->lockForUpdate()
                               ->first();

            if (!$invoiceSeries) {
                $invoiceSeries = self::create([
                    'series' => $series,
                    'year' => $year,
                    'current_number' => 1,
                    'is_active' => true
                ]);
            } else {
                $invoiceSeries->increment('current_number');
            }

            return $invoiceSeries->current_number;
        });
    }

    /**
     * Get the current active series for the year
     */
    public static function getActiveSeries($year = null)
    {
        $year = $year ?: date('Y');
        
        return self::where('is_active', true)
                  ->where('year', $year)
                  ->value('series') ?: 'F';
    }

    /**
     * Sync current_number with actual database usage
     * This method scans your invoices table and updates current_number
     */
 public function syncWithActualUsage()
{
    return DB::transaction(function () {
        // Get all invoices that match either format for this series and year
        $patternWithDashes = $this->series . '-____-' . $this->year;
        $patternWithoutDashes = $this->series . '___' . $this->year;
        
        $invoices = DB::table('invoices')
                     ->where(function ($query) use ($patternWithDashes, $patternWithoutDashes) {
                         $query->where('invoice_no', 'LIKE', str_replace('____', '%', $patternWithDashes))
                               ->orWhere('invoice_no', 'LIKE', str_replace('___', '%', $patternWithoutDashes));
                     })
                     ->pluck('invoice_no');
        
        $highestUsed = 0;
        foreach ($invoices as $invoiceNo) {
            $number = 0;
            
            // Check if it's the dashed format (F-0001-2025)
            if (strpos($invoiceNo, '-') !== false) {
                $parts = explode('-', $invoiceNo);
                if (count($parts) >= 3) {
                    $number = (int) $parts[1]; // Remove leading zeros
                }
            } else {
                // Handle format like F0012025
                if (preg_match('/^' . preg_quote($this->series) . '(\d{3})' . preg_quote($this->year) . '$/', $invoiceNo, $matches)) {
                    $number = (int) $matches[1];
                }
            }
            
            $highestUsed = max($highestUsed, $number);
        }
        
        Log::info("Syncing invoice series with actual usage", [
            'series_id' => $this->id,
            'series' => $this->series,
            'year' => $this->year,
            'old_current' => $this->current_number,
            'new_current' => $highestUsed,
            'highest_used' => $highestUsed,
            'invoices_found' => $invoices->count()
        ]);

        $this->update(['current_number' => $highestUsed]);
        
        return $this;
    });
}


    /**
     * Reset the series current number to 0
     */
    public function resetNumber()
    {
        return DB::transaction(function () {
            Log::info("Resetting invoice series number", [
                'series_id' => $this->id,
                'series' => $this->series,
                'year' => $this->year,
                'old_number' => $this->current_number
            ]);
            
            $this->update(['current_number' => 0]);
            return $this;
        });
    }

    /**
     * Check if this series can be safely deleted
     */
   public function canBeDeleted()
{
    // Check if there are actual invoices using this series/year pattern
    $pattern = $this->series . '-____-' . $this->year;
    $hasInvoices = DB::table('invoices')
                    ->where('invoice_no', 'LIKE', str_replace('____', '%', $pattern))
                    ->exists();
    
    return !$this->is_active && !$hasInvoices;
}

    /**
     * Check if this series has been used (check actual database, not just current_number)
     */
public function hasBeenUsed()
{
    $patternWithDashes = $this->series . '-____-' . $this->year;
    $patternWithoutDashes = $this->series . '___' . $this->year;
    
    return DB::table('invoices')
             ->where(function ($query) use ($patternWithDashes, $patternWithoutDashes) {
                 $query->where('invoice_no', 'LIKE', str_replace('____', '%', $patternWithDashes))
                       ->orWhere('invoice_no', 'LIKE', str_replace('___', '%', $patternWithoutDashes));
             })
             ->exists();
}

    /**
     * Format the invoice number
     */
    public function formatInvoiceNumber($number = null)
    {
        $number = $number ?: $this->current_number;
        return $this->series . '-' . str_pad($number, 4, '0', STR_PAD_LEFT) . '-' . $this->year;
    }

    /**
     * Get statistics about this series
     */
  public function getUsageStats()
{
    $patternWithDashes = $this->series . '-____-' . $this->year;
    $patternWithoutDashes = $this->series . '___' . $this->year;
    
    $invoices = DB::table('invoices')
                 ->where(function ($query) use ($patternWithDashes, $patternWithoutDashes) {
                     $query->where('invoice_no', 'LIKE', str_replace('____', '%', $patternWithDashes))
                           ->orWhere('invoice_no', 'LIKE', str_replace('___', '%', $patternWithoutDashes));
                 })
                 ->pluck('invoice_no');
    
    $totalInvoices = $invoices->count();
    $highestUsed = 0;
    
    foreach ($invoices as $invoiceNo) {
        $number = 0;
        
        // Check if it's the dashed format (F-0001-2025)
        if (strpos($invoiceNo, '-') !== false) {
            $parts = explode('-', $invoiceNo);
            if (count($parts) >= 3) {
                $number = (int) $parts[1];
            }
        } else {
            // Handle format like F0012025
            if (preg_match('/^' . preg_quote($this->series) . '(\d{3})' . preg_quote($this->year) . '$/', $invoiceNo, $matches)) {
                $number = (int) $matches[1];
            }
        }
        
        $highestUsed = max($highestUsed, $number);
    }
    
    return [
        'total_invoices' => $totalInvoices,
        'highest_used_number' => $highestUsed,
        'current_series_number' => $this->current_number,
        'gaps_exist' => $totalInvoices < $highestUsed,
        'formats_found' => [
            'with_dashes' => $invoices->filter(function($inv) { return strpos($inv, '-') !== false; })->count(),
            'without_dashes' => $invoices->filter(function($inv) { return strpos($inv, '-') === false; })->count()
        ]
    ];
}
public static function getNextNumber($series = null, $year = null)
{
    return self::getNextAvailableNumber($series, $year);
}
    /**
     * Scope for only active series
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for current year
     */
    public function scopeCurrentYear($query, $year = null)
    {
        $year = $year ?: date('Y');
        return $query->where('year', $year);
    }
}