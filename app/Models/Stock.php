<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $table = 'stocks';

    protected $fillable = [
        'inventory_id',
        'sale_id',
        'previous_stock',
        'quantity_sold',
        'stocks_left',
        'name',
        'barcode',
    ];
}


