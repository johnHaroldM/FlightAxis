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

    // Bank accounts are company-wide (no user_id column), so there is no owning user.

    /**
     * Invoices that use this bank account (if applicable).
     */
    public function invoices()
    {
        return $this->hasMany(Receipt::class, 'bank_account_id');
    }


}
