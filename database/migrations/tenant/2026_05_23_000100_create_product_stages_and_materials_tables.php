<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create product_stages table
        Schema::connection('tenant')->create('product_stages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('stage_name');
            $table->integer('quantity')->default(0);
            $table->string('color', 50)->default('blue'); // blue, red, green, yellow, orange, purple
            $table->text('note')->nullable();
            $table->integer('order_index')->default(0);
            $table->string('assigned_staff')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('warehouse_products')->onDelete('cascade');
        });

        // 2. Create stage_materials table
        Schema::connection('tenant')->create('stage_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stage_id');
            $table->string('material_name');
            $table->decimal('quantity_needed', 15, 3)->default(0.000);
            $table->timestamps();

            $table->foreign('stage_id')->references('id')->on('product_stages')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('stage_materials');
        Schema::connection('tenant')->dropIfExists('product_stages');
    }
};
