<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseProductLocation extends Model
{
    use HasFactory;

    protected $connection = 'tenant';
    protected $table = 'warehouse_product_locations';

    protected $fillable = [
        'product_id',
        'location_id',
        'zone',
        'shelf',
        'compartment',
    ];

    public function location()
    {
        return $this->belongsTo(WarehouseLocation::class, 'location_id');
    }

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'product_id');
    }
}
