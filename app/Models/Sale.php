<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id', 'date', 'nm_id', 'name', 'brand', 'vendor_code',
        'quantity', 'total_price', 'price_with_discount', 'warehouse_name',
        'region', 'srid'
    ];

    protected $casts = [
        'date' => 'datetime',
        'total_price' => 'decimal:2',
        'price_with_discount' => 'decimal:2',
    ];
}