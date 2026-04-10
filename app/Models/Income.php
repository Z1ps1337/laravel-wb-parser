<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'nm_id', 'name', 'brand', 'vendor_code', 'quantity',
        'total_price', 'warehouse_name', 'status'
    ];

    protected $casts = [
        'date' => 'datetime',
        'total_price' => 'decimal:2',
    ];
}