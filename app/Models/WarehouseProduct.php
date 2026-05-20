<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseProduct extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'name',
        'category_id',
        'zone',
        'shelf',
        'compartment',
        'images',
        'location_images'
    ];

    protected $casts = [
        'images' => 'array',
        'location_images' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(WarehouseCategory::class, 'category_id');
    }

    public function locations()
    {
        return $this->hasMany(WarehouseProductLocation::class, 'product_id');
    }
}
