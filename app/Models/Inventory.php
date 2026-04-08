<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'name',
        'description',
        'barcode',
        'sku',
        'category',
        'subcategory',
        'brand',
        'unit',
        'cost_price',
        'selling_price',
        'current_stock',
        'minimum_stock',
        'maximum_stock',
        'expiration_date',
        'supplier',
        'location',
        'status',
        'image_path'
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'expiration_date' => 'date',
    ];

    // Include computed fields in JSON responses
    protected $appends = [
        'needs_reorder',
        'reorder_point',
        'reorder_quantity',
    ];

    // Scopes for filtering
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeLowStock($query)
    {
        return $query->where('current_stock', '<=', 5); // Consider stock <= 5 as low stock
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('expiration_date', '<=', Carbon::now()->addDays($days))
                    ->where('expiration_date', '>=', Carbon::now());
    }

    // Accessors
    public function getStockStatusAttribute()
    {
        if ($this->current_stock <= 0) {
            return 'out_of_stock';
        } elseif ($this->current_stock <= 5) {
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }

    public function getStockStatusColorAttribute()
    {
        switch ($this->stock_status) {
            case 'out_of_stock':
                return 'red';
            case 'low_stock':
                return 'yellow';
            default:
                return 'green';
        }
    }

    public function getDaysUntilExpirationAttribute()
    {
        if (!$this->expiration_date) {
            return null;
        }
        return Carbon::now()->diffInDays($this->expiration_date, false);
    }

    public function getProfitMarginAttribute()
    {
        if ($this->cost_price > 0) {
            return (($this->selling_price - $this->cost_price) / $this->cost_price) * 100;
        }
        return 0;
    }

    // Reorder helpers based only on inventory table values
    public function getNeedsReorderAttribute(): bool
    {
        $minimum = (int) ($this->minimum_stock ?? 0);
        return (int) $this->current_stock <= $minimum;
    }

    public function getReorderPointAttribute(): int
    {
        return (int) ($this->minimum_stock ?? 0);
    }

    public function getReorderQuantityAttribute(): int
    {
        $current = (int) $this->current_stock;
        $max = (int) ($this->maximum_stock ?? 0);
        $min = (int) ($this->minimum_stock ?? 0);

        // Prefer filling up to maximum_stock if defined; otherwise at least up to min + small buffer
        if ($max > 0) {
            return max(0, $max - $current);
        }
        return max(0, ($min + 5) - $current);
    }
}
