<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SimpleProductionOrder extends Model
{
    use HasFactory;

    protected $connection = 'tenant';
    protected $table = 'simple_production_orders';

    protected $fillable = [
        'code',
        'product_id',
        'quantity',
        'status',
        'bom_snapshot'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'bom_snapshot' => 'array'
    ];

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'product_id');
    }
}
