<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionOrder extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'workflow_template_id',
        'target_quantity',
        'status',
        'batch_no',
        'serial_no',
        'scheduled_start',
        'actual_start',
        'completed_at',
    ];

    public function workflow()
    {
        return $this->belongsTo(WorkflowTemplate::class, 'workflow_template_id');
    }

    public function steps()
    {
        return $this->hasMany(ProductionOrderStep::class, 'production_order_id');
    }
}
?>
