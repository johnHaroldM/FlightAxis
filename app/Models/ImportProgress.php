<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'filename',
        'status',
        'progress_percentage',
        'current_message',
        'success_count',
        'error_count',
        'sheet_results',
        'errors',
        'started_at',
        'completed_at'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'sheet_results' => 'array',
        'errors' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
