<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapstoneInventory extends Model
{
    use HasFactory;

    protected $connection = 'capstone';

    protected $table = 'inventory';

    /**
     * The capstone inventory table contains columns that differ per deployment.
     * Guard nothing so we can safely fill only the columns we detect at runtime.
     */
    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}

