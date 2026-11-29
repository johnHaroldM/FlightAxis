<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ExpenseMedia extends Model
{
    use HasFactory;

    protected $table = 'expense_media';

    protected $fillable = [
        'expense_id',
        'filename',
        'original_name',
        'mime_type',
        'file_size',
        'file_path',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    // Relationship back to expense
    public function expense()
    {
        return $this->belongsTo(GeneralExpenses::class, 'expense_id');
    }

    // Helper method to check if file is an image
    public function isImage()
    {
        return strpos($this->mime_type, 'image/') === 0;
    }

    // URL of the file: served through an owner-checked route (the file itself lives in private storage).
    public function getFileUrl()
    {
        return route('expenses.media.view', $this);
    }

    // Helper method to get file size in human readable format
    public function getFormattedFileSize()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes >= 1024 && $i < 3; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
