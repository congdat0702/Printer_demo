<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::connection('tenant')->create('bom_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('warehouse_products')
                ->onDelete('cascade');
            $table->foreignId('component_id')
                ->constrained('warehouse_products')
                ->onDelete('cascade');
            $table->decimal('qty', 12, 4)->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('bom_items');
    }
};
