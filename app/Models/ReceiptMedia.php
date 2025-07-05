<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReceiptMedia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'receipt_media';
    
    protected $fillable = [
        'receipt_media',
        'receipt_id',
        'description'
    ];

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }
}
