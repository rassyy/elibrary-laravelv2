<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'author',
        'category_id',
        'isbn',
        'description',
        'type',
        'cover_url',
        'stock',
        'shelf_location',
        'file_url',
        'total_borrowed',
    ];

    // ── Relationships ──

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class)->whereIn('status', ['active', 'overdue']);
    }

    // ── Scopes ──

    public function scopePhysical($query)
    {
        return $query->where('type', 'physical');
    }

    public function scopeEbook($query)
    {
        return $query->where('type', 'ebook');
    }

    public function scopeAvailable($query)
    {
        return $query->where(function ($q) {
            $q->where('type', 'ebook')
              ->orWhere(function ($q2) {
                  $q2->where('type', 'physical')->where('stock', '>', 0);
              });
        });
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('author', 'like', "%{$term}%")
              ->orWhere('isbn', 'like', "%{$term}%");
        });
    }

    // ── Accessors ──

    public function getIsPhysicalAttribute(): bool
    {
        return $this->type === 'physical';
    }

    public function getIsEbookAttribute(): bool
    {
        return $this->type === 'ebook';
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->is_ebook || $this->stock > 0;
    }

    public function getStockDisplayAttribute(): string
    {
        return $this->is_ebook ? '∞' : (string) $this->stock;
    }
}
