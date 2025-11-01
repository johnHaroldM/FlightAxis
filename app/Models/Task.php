<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
   use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'status',
        'assigned_to',
        'created_by',
        'due_date',
        'priority'
    ];
  protected $casts = [
        'due_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
         'deleted_at' => 'datetime', // ✅ add this line
    ];
    /**
     * Get the invoices associated with the task.
     */
    public function invoices()
    {
        return $this->belongsToMany(Invoice::class, 'task_invoice', 'task_id', 'invoice_id')
                    ->withTimestamps();
    }

    /**
     * Get the user that created the task.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user that the task is assigned to.
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
       public function scopeAvailable($query)
    {
        return $query->whereNull('assigned_to')->where('status', 'Pending');
    }
        public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }
  public function getIsOverdueAttribute()
    {
        return $this->due_date && 
               $this->due_date->isPast() && 
               $this->status !== 'Completed';
    }
}
