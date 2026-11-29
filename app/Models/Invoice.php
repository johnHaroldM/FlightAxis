<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $table = 'invoices';
    protected $fillable = [
        'invoice_no', 'date_issued', 'currency', 'amount', 'status',
        'client_id', 'description', 'expenses', 'revenue', 'user_id',
        'gross_month', 'special_mention', 'company_address_id','subtotal','include_vat','vat_amount'
    ];

    // Auto-generate invoice number when creating
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($invoice) {
            if (empty($invoice->invoice_no)) {
                // Use the InvoiceSeries system instead of simple generation
                $invoiceData = InvoiceSeries::getNextAvailableNumber();
                
                $invoice->invoice_no = $invoiceData['formatted']; // e.g., "F-0001-2025"
            }
            
            // Set date_issued to current date if not provided
            if (empty($invoice->date_issued)) {
                $invoice->date_issued = now()->toDateString();
            }
            
            // Set user_id to current user if not provided and user is authenticated
            if (empty($invoice->user_id) && auth()->check()) {
                $invoice->user_id = auth()->id();
            }
        });
    }

    // Remove the old generateInvoiceNumber method since we're using InvoiceSeries now

    // Your existing relationships
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }

    public function currencyConversions()
    {
        return $this->morphMany(CurrencyConversion::class, 'convertible');
    }

    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'task_invoice', 'invoice_id', 'task_id')
                    ->withTimestamps();
    }

    // Invoices have no bank_account_id column: the bank account is chosen per receipt (Receipt::bankAccount()).

    public function companyAddress()
    {
        return $this->belongsTo(CompanyAddress::class, 'company_address_id');
    }

    public function forceDeleteDirectly()
    {
        return parent::forceDelete();
    }
    
    /**
     * Get formatted invoice details for deletion confirmation
     */
    public function getClientNameAttribute()
    {
        return optional($this->client)->client_name ?? 'Unknown Client';
    }

    public function getDeletionDetailsAttribute()
    {
        return [
            'invoice_no' => $this->invoice_no,
            'client_name' => $this->client_name,
            'amount' => $this->currency . ' ' . number_format($this->amount, 2),
            'date_issued' => date('M d, Y', strtotime($this->date_issued))
        ];
    }
}