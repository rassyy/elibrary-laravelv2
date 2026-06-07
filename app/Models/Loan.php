<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_code',
        'user_id',
        'book_id',
        'admin_id',
        'borrowed_at',
        'due_at',
        'returned_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_at'      => 'date',
            'returned_at' => 'date',
        ];
    }

    // ── Relationships ──

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    // ── Scopes ──

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
    }

    public function scopeActiveOrOverdue($query)
    {
        return $query->whereIn('status', ['active', 'overdue']);
    }

    // ── Accessors ──

    public function getIsOverdueAttribute(): bool
    {
        return in_array($this->status, ['active', 'overdue']) && $this->due_at->isPast();
    }

    public function getOverdueDaysAttribute(): int
    {
        if (!$this->is_overdue) {
            return 0;
        }

        return (int) $this->due_at->diffInDays(now());
    }

    public function getDaysRemainingAttribute(): int
    {
        if (!in_array($this->status, ['active', 'overdue'])) {
            return 0;
        }

        return max(0, (int) now()->diffInDays($this->due_at, false));
    }

    public function getCalculatedFineAttribute(): float
    {
        return $this->overdue_days * config('library.fine_per_day');
    }

    // ── Boot ──

    protected static function booted(): void
    {
        static::creating(function (Loan $loan) {
            if (empty($loan->transaction_code)) {
                $loan->transaction_code = 'TRX-' . strtoupper(Str::random(8));
            }
        });
    }
}
