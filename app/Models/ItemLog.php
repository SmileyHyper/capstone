<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemLog extends Model
{
    use HasFactory;

    protected $table = 'items_logs';

    protected $fillable = [
        'item_id',
        'inventory_id',
        'product_name',
        'category',
        'stocks_left',
        'expiration_date',
        'batch_number',
        'action',
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'stocks_left' => 'integer',
    ];

    // Relationships
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}

