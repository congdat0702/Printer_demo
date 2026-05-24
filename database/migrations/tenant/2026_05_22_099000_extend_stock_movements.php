<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('tenant')->create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('warehouse_products')->onDelete('cascade');
            $table->enum('type', ['IN', 'OUT', 'WIP', 'SCRAP']);
            $table->unsignedInteger('quantity');
            $table->enum('reference_type', ['production_order', 'purchase', 'manual_adjustment', 'transfer']);
            $table->unsignedBigInteger('reference_id');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('stock_movements');
    }
};
?>
