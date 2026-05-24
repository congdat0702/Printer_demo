<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowStep extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'workflow_template_id',
        'name',
        'step_order',
        'estimated_time',
        'labor_cost',
        'settings_json',
    ];

    protected $casts = [
        'settings_json' => 'array',
    ];

    public function workflow()
    {
        return $this->belongsTo(WorkflowTemplate::class, 'workflow_template_id');
    }

    public function outputs()
    {
        return $this->hasMany(StepOutput::class, 'workflow_step_id');
    }

    public function bomItems()
    {
        return $this->hasMany(BomItem::class, 'workflow_step_id');
    }
}
?>
