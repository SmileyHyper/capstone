<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'product_name',
        'category',
        'stocks_left',
        'expiration_date',
        'batch_number',
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'stocks_left' => 'integer',
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}


