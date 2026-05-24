<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseProductionLog extends Model
{
    use HasFactory;

    protected $connection = 'tenant';
    protected $table = 'warehouse_production_logs';

    protected $fillable = [
        'product_id',
        'quantity',
        'consumed_details',
    ];

    protected $casts = [
        'quantity' => 'float',
        'consumed_details' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'product_id');
    }
}
