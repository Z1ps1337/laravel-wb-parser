<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'date', 'nm_id', 'name', 'brand', 'vendor_code',
        'quantity', 'total_price', 'warehouse_name', 'region', 'srid'
    ];

    protected $casts = [
        'date' => 'datetime',
        'total_price' => 'decimal:2',
    ];
}