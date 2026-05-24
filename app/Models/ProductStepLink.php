<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductStepLink extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = ['product_id', 'step_id', 'step_order'];

    public function product()
    {
        return $this->belongsTo(WarehouseProduct::class, 'product_id');
    }

    public function step()
    {
        return $this->belongsTo(ManufacturingStep::class, 'step_id');
    }
}
?>
