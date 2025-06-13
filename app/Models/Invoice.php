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
        'gross_month', 'special_mention', 'company_address_id'
    ];

    // Auto-generate invoice number when creating
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($invoice) {
            if (empty($invoice->invoice_no)) {
                $invoice->invoice_no = static::generateInvoiceNumber();
            }
        });
    }

    // Simple invoice number generator
    public static function generateInvoiceNumber()
    {
        $lastInvoice = static::latest('id')->first();
        $nextNumber = $lastInvoice ? $lastInvoice->id + 1 : 1;
        
        return 'INV-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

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

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function companyAddress()
    {
        return $this->belongsTo(CompanyAddress::class, 'company_address_id');
    }
}