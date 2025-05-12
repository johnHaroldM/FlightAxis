<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class CompanyAddress extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'company_addresses';

    protected $fillable = [
        'address_name',
        'building_no',
        'street',
        'city',
        'region',
        'postal_code',
        'country',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public $timestamps = true;
}
