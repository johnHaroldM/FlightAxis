<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory;
    use SoftDeletes;
    // Table name (optional if it's the default plural form)
    protected $table = 'client';

    // The attributes that are mass assignable
    protected $fillable = [
        'client_name'
    ];

    // Define the relationship with Invoice
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'client_id');
    }

    /** Invoices and receipts (including trashed ones) are never deleted along with their client. */
    public function hasBusinessRecords(): bool
    {
        return Invoice::withTrashed()->where('client_id', $this->id)->exists()
            || Receipt::withTrashed()->where('client_id', $this->id)->exists();
    }
    // In Client.php model
    public function address()
    {
        return $this->hasMany(ClientAddress::class);
    }
    
}
