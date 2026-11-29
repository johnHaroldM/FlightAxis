<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
        'status', // Add status to fillable
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'deactivated_at' => 'datetime', // Add cast for deactivated_at
        ];
    }

    // Existing relationships...
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'user_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Add relationship for who deactivated the user
    public function deactivatedBy()
    {
        return $this->belongsTo(User::class, 'deactivated_by');
    }

    // Existing permission methods...
    public function permissions()
    {
        return $this->role ? $this->role->permissions : collect();
    }

    public function hasPermission($perm)
    {
        return $this->permissions()->contains('name', $perm);
    }

    public function isAdmin()
    {
        return $this->role && $this->role->name === 'admin';
    }

    // New status methods
    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isInactive()
    {
        return $this->status === 'inactive';
    }

    /**
     * Invoices (including trashed ones) and expenses are business records that are never deleted
     * along with the user who created them; such accounts are deactivated instead of deleted.
     */
    public function ownsBusinessRecords(): bool
    {
        return Invoice::withTrashed()->where('user_id', $this->id)->exists()
            || GeneralExpenses::where('user_id', $this->id)->exists();
    }

    public function deactivate($deactivatedBy = null)
    {
        $this->update([
            'status' => 'inactive',
            'deactivated_at' => now(),
            'deactivated_by' => $deactivatedBy
        ]);
    }

    public function activate()
    {
        $this->update([
            'status' => 'active',
            'deactivated_at' => null,
            'deactivated_by' => null
        ]);
    }

    // Scopes for filtering
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
}