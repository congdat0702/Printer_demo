<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseProductLocation extends Model
{
    use HasFactory;

    protected $table = 'warehouse_product_locations';

    protected $fillable = ['product_id', 'zone', 'shelf', 'compartment'];

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'product_id');
    }
}
