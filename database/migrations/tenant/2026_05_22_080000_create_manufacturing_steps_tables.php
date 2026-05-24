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
        // Table storing individual manufacturing steps (e.g., Cắt dây, Tước dây, Chấm chì)
        Schema::connection('tenant')->create('manufacturing_steps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('order')->default(0); // order for display
            $table->timestamps();
        });

        // Pivot linking a product (raw material / semi‑finished) to its sequence of steps
        Schema::connection('tenant')->create('product_step_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('warehouse_products')->onDelete('cascade');
            $table->foreignId('step_id')->constrained('manufacturing_steps')->onDelete('cascade');
            $table->unsignedInteger('step_order')->default(0); // order of this step for the product
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('product_step_links');
        Schema::connection('tenant')->dropIfExists('manufacturing_steps');
    }
};
?>
