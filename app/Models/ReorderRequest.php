<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReorderRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'name',
        'barcode',
        'requested_quantity',
        'status',
        'requested_by',
        'ordered_at',
        'received_at',
        'notes',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}


