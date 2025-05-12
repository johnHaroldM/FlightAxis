<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyConversion extends Model
{
    protected $table = 'currency_conversions';

    protected $fillable = [
        'convertible_id',
        'convertible_type',
        'from_currency',
        'original_amount',
        'to_currency',
        'converted_amount',
        'exchange_rate',
        'converted_at',
    ];

    protected $dates = ['converted_at'];

    /**
     * Get the parent convertible model (morph to any model).
     */
    public function convertible()
    {
        return $this->morphTo();
    }
}
