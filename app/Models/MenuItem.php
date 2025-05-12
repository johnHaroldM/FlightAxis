<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class MenuItem extends Model
{
    protected $table = 'menu_items';

    protected $fillable = [
        'name',
        'route',
        'permission_name',
        'parent_id',
        'order',
    ];

    // Relationships

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id', 'id')->orderBy('order');
    }

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_name', 'name');
    }
}