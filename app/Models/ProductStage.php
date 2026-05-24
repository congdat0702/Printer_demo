<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductStage extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'product_id',
        'stage_name',
        'quantity',
        'color',
        'note',
        'order_index',
        'assigned_staff',
    ];

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'product_id');
    }

    public function materials()
    {
        return $this->hasMany(StageMaterial::class, 'stage_id');
    }
}
