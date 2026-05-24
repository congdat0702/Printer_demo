<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowTemplate extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = ['product_id', 'name', 'description', 'status'];

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'product_id');
    }

    public function steps()
    {
        return $this->hasMany(WorkflowStep::class, 'workflow_template_id');
    }
}
?>
