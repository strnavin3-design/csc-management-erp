<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'branch_id',
        'name',
        'employee_code',
        'email',
        'phone',
        'password',
        'is_active',
        'last_login_at',
        'last_login_ip',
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
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(Branch::class, 'branch_user');
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class);
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(WorkAssignment::class, 'assigned_to');
    }

    public function isAdminPanelUser(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin', 'branch_manager', 'accountant']);
    }

    public function getRoleLabelAttribute(): string
    {
        $role = $this->roles->first()?->name ?? 'user';

        return match ($role) {
            'super_admin' => 'Super Admin',
            'admin' => 'Admin',
            'branch_manager' => 'Branch Manager',
            'accountant' => 'Accountant',
            'operator' => 'Operator',
            'cashier' => 'Cashier',
            'field_staff' => 'Field Staff',
            default => ucwords(str_replace('_', ' ', $role)),
        };
    }
}
