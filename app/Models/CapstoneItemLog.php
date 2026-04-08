<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapstoneItemLog extends Model
{
    use HasFactory;

    protected $connection = 'capstone';
    
    protected $table = 'item_logs';

    protected $fillable = [
        'batch_number',
        'product_name',
        'barcode',
        'stocks_left',
        'stocks',
        'date',
    ];

    protected $casts = [
        'stocks_left' => 'integer',
        'stocks' => 'integer',
        'date' => 'date',
    ];
}

