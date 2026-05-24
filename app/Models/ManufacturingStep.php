<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingStep extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = ['name', 'step_order', 'description'];

    public function productLinks()
    {
        return $this->hasMany(ProductStepLink::class, 'step_id');
    }
}
?>
