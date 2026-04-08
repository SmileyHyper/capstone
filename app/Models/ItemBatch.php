<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ItemBatch extends Model
{
    use HasFactory;

    protected $table = 'item_batches';

    protected $fillable = [
        'inventory_id',
        'batch_number',
        'expiration_date',
        'quantity',
        'remaining_quantity',
        'manufacturing_date',
        'supplier',
        'cost_price',
        'notes',
        'status',
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'manufacturing_date' => 'date',
        'cost_price' => 'decimal:2',
        'quantity' => 'integer',
        'remaining_quantity' => 'integer',
    ];

    // Relationships
    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->where('remaining_quantity', '>', 0);
    }

    public function scopeExpired($query)
    {
        return $query->where('expiration_date', '<', now())
                    ->orWhere('status', 'expired');
    }

    public function scopeExpiringSoon($query, $days = 7)
    {
        return $query->whereBetween('expiration_date', [now(), now()->addDays($days)])
                    ->where('status', 'active');
    }

    // Accessors
    public function getIsExpiredAttribute()
    {
        return $this->expiration_date && $this->expiration_date < now();
    }

    public function getDaysUntilExpirationAttribute()
    {
        if (!$this->expiration_date) {
            return null;
        }
        return now()->diffInDays($this->expiration_date, false);
    }
}

