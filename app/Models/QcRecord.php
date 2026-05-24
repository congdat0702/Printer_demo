<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcRecord extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = [
        'production_order_step_id',
        'done_qty',
        'passed_qty',
        'failed_qty',
        'notes',
        'session_label',
        'session_type',
    ];

    public function orderStep()
    {
        return $this->belongsTo(ProductionOrderStep::class, 'production_order_step_id');
    }
}
