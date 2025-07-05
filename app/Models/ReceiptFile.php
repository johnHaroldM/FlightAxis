<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ReceiptFile extends Model
{
    use SoftDeletes;
    
    protected $table = 'receipt_files';

    protected $fillable = [
        'receipt_id',
        'file_path',
    ];

    protected $dates = ['deleted_at'];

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