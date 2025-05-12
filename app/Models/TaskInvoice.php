<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskInvoice extends Model
{
    protected $table = 'task_invoice'; // Set the table name if it's not following Laravel's default naming convention

    // If you want to keep track of additional columns in the pivot table
    protected $fillable = [
        'task_id',
        'invoice_id',
    ];

    // You can also define relationships here if needed, although in most cases pivot tables don't need them
    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
