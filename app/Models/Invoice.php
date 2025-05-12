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
        'client_id', 'description', 'expenses', 'revenue', 'user_id','gross_month','special_mention','company_address_id'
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

    // In Invoice model
    public function receipts()  // Change to plural if one invoice can have many receipts
    {
        return $this->hasMany(Receipt::class);
    }
    public function currencyConversions()
    {
        return $this->morphMany(CurrencyConversion::class, 'convertible');
    }
    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'task_invoice', 'invoice_id', 'task_id')
                    ->withTimestamps();
    }
    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }
    public function companyAddress()
{
    return $this->belongsTo(CompanyAddress::class, 'company_address_id');
}

}
