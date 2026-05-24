<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseProduct extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $appends = ['code'];

    protected $fillable = [
        'name',
        'code',
        'category_id',
        'type',
        'quantity',
        'zone',
        'shelf',
        'compartment',
        'images',
        'location_images',
        'is_bom_only',
        'formula'
    ];

    protected $casts = [
        'images' => 'array',
        'location_images' => 'array',
        'quantity' => 'float',
        'is_bom_only' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(WarehouseCategory::class, 'category_id');
    }

    public function locations()
    {
        return $this->hasMany(WarehouseProductLocation::class, 'product_id');
    }

    public function bom()
    {
        return $this->hasMany(WarehouseProductBom::class, 'product_id');
    }

    public function bomComponents()
    {
        return $this->belongsToMany(WarehouseProduct::class, 'warehouse_product_boms', 'product_id', 'component_id')
            ->withPivot(['quantity', 'formula'])
            ->withTimestamps();
    }

    public function productionLogs()
    {
        return $this->hasMany(WarehouseProductionLog::class, 'product_id');
    }

    public function getCodeAttribute()
    {
        return $this->attributes['code'] ?? $this->name;
    }
}
