<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionOrderStep extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'production_order_id',
        'workflow_step_id',
        'status',
        'started_at',
        'finished_at',
        'actual_quantity',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(ProductionOrder::class, 'production_order_id');
    }

    public function workflowStep()
    {
        return $this->belongsTo(WorkflowStep::class, 'workflow_step_id');
    }

    public function qcRecords()
    {
        return $this->hasMany(QcRecord::class, 'production_order_step_id');
    }
}
