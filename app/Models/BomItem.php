<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BomItem extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = ['product_id', 'component_id', 'workflow_step_id', 'qty', 'formula'];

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
