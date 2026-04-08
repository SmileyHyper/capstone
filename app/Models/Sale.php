<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'subtotal',
        'discount',
        'tax',
        'total',
        'cash_tendered',
        'change_due',
        'payment_method',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'cash_tendered' => 'decimal:2',
        'change_due' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function getItemsCountAttribute(): int
    {
        return $this->saleItems()->sum('quantity');
    }

    public function getTotalAmountAttribute(): ?float
    {
        return $this->total ? (float) $this->total : null;
    }
}
