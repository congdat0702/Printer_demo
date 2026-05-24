<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StageMaterial extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'stage_id',
        'material_name',
        'quantity_needed',
    ];

    public function stage()
    {
        return $this->belongsTo(ProductStage::class, 'stage_id');
    }
}
