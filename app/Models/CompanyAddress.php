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
    // app/Models/CompanyAddress.php

public function getFullAddressAttribute()
{
    $parts = array_filter([
        $this->building_no,
        $this->street,
        $this->city,
        $this->region,
        $this->postal_code,
        $this->country,
    ]);

    return implode(', ', $parts);
}

}
