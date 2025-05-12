<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClientAddress extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'client_address'; // 👈 Add this line
    protected $fillable = [
        'building_no',
        'street',
        'city',
        'region',
        'postal_code',
        'country'
    ];
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
