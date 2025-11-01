<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class GeneralExpenses extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel convention)
    protected $table = 'general_expenses';

    // Fillable fields for mass assignment
    protected $fillable = [
        'user_id',
        'description',
        'amount',
        'category',
        'date',
    ];

    // If you want to cast certain attributes
    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    // Relationship to User (assuming there's a User model)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship to media files
    public function media()
    {
        return $this->hasMany(ExpenseMedia::class, 'expense_id');
    }

    // Helper method to get image files only
    public function images()
    {
        return $this->media()->where('mime_type', 'like', 'image/%');
    }

    // Helper method to get all media files
    public function getAllMedia()
    {
        return $this->media()->orderBy('created_at', 'asc');
    }
}
