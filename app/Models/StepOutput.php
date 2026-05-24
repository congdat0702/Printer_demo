<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StepOutput extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = ['workflow_step_id', 'output_product_id', 'qty', 'defect_qty', 'output_type'];

    public function step()
    {
        return $this->belongsTo(WorkflowStep::class, 'workflow_step_id');
    }

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'output_product_id');
    }
}
?>
