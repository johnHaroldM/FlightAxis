<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReceiptItem extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $fillable = [
        'receipt_id',
        'description',
        'currency',
        'unit_price',
        'quantity',
        'rate',
        'active_flag',
        'subtotal',
        'vat_amount'
    ];
    
    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }
}
