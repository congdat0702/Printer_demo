<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseProductBom extends Model
{
    use HasFactory;

    protected $connection = 'tenant';
    protected $table = 'warehouse_product_boms';

    protected $fillable = [
        'product_id',
        'component_id',
        'workflow_step_id',
        'quantity',
        'formula',
    ];

    protected $casts = [
        'quantity' => 'float',
    ];

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'product_id');
    }

    public function component()
    {
        return $this->belongsTo(WarehouseProduct::class, 'component_id');
    }

    public function workflowStep()
    {
        return $this->belongsTo(WorkflowStep::class, 'workflow_step_id');
    }
}
