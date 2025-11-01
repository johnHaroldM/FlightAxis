<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receipt extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $fillable = [
        'invoice_id',
        'trip_reference',
        'operator',
        'aircraft_type',
        'aircraft_registry',
        'remarks',
        'payment_terms',
        'grand_total',
        'subtotal',
        'included_vat',
        'vat_amount'
    ];
    
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
    
    public function receiptItems()
{
    return $this->hasMany(ReceiptItem::class);
}
    public function receiptMedia()  // <-- this must match your eager load
    {
        return $this->hasMany(ReceiptMedia::class);
    }
    public function client()  // <-- assuming there's a client_id in your receipts table
    {
        return $this->belongsTo(Client::class);
    }
    // In your Receipt model:
    public function currencyConversions()
    {
        return $this->morphMany(CurrencyConversion::class, 'convertible');
    }
    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

}
