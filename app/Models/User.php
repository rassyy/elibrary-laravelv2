<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'avatar',
        'role',
        'status',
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
        ];
    }

    // ── Relationships ──

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class)->whereIn('status', ['active', 'overdue']);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function unpaidFines(): HasMany
    {
        return $this->hasMany(Fine::class)->where('status', 'unpaid');
    }

    public function processedLoans(): HasMany
    {
        return $this->hasMany(Loan::class, 'admin_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    // ── Scopes ──

    public function scopeMembers($query)
    {
        return $query->where('role', 'member');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ── Accessors ──

    public function getIsAdminAttribute(): bool
    {
        return $this->role === 'admin';
    }

    public function getIsMemberAttribute(): bool
    {
        return $this->role === 'member';
    }

    public function getCanBorrowAttribute(): bool
    {
        return $this->status === 'active'
            && $this->activeLoans()->count() < config('library.max_loans_per_member');
    }

    public function getTotalUnpaidFinesAttribute(): float
    {
        return (float) $this->unpaidFines()->sum('amount');
    }
}
