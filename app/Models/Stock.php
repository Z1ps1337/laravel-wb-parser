<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'nm_id', 'name', 'brand', 'vendor_code', 'quantity', 'warehouse_name'
    ];

    protected $casts = [
        'date' => 'date',
    ];
}