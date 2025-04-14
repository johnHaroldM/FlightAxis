<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory;
    use SoftDeletes;
    // Table name (optional if it's the default plural form)
    protected $table = 'invoices';

    // The attributes that are mass assignable
    protected $fillable = [
        'invoice_no', 'date_issued', 'currency', 'amount', 'status',
        'client_id', 'description', 'expenses', 'revenue', 'user_id'
    ];

    // Define the relationship with Client
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // Define the relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function receipt()
    {
        return $this->hasOne(Receipt::class);
    }
}
