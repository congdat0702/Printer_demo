<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseCategory extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'name',
        'parent_id',
    ];

    public function parent()
    {
        return $this->belongsTo(WarehouseCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(WarehouseCategory::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(WarehouseProduct::class, 'category_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
