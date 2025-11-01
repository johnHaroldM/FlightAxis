<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BankAccount extends Model
{
    use HasFactory;

    protected $table = 'bank_accounts';

    protected $fillable = [
        'bank_name',
        'account_name',
        'account_number',
        'swift_code',
        'address',
        'bank_code'

    ];

    /**
     * The user who owns this bank account.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Invoices that use this bank account (if applicable).
     */
    public function invoices()
    {
        return $this->hasMany(Receipt::class, 'bank_account_id');
    }


}
