<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceiptFile extends Model
{
    protected $table = 'receipt_files';

    protected $fillable = [
        'receipt_id',
        'file_path',
    ];

    // Relationship to Receipt
    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }
    public function files()
    {
        return $this->hasMany(ReceiptFile::class);
    }
}
