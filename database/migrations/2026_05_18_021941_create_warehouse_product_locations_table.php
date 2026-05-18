<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouse_product_locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('zone', 50);      // Mã tầng: T1, T2, CT1, CT2, ST, CT3, GT3
            $table->string('shelf', 50);     // Mã kệ: LEFT, RIGHT, DOOR, WINDOW, FLOOR, MIDDLE
            $table->integer('compartment')->default(0); // Ngăn 1-5, 0 = không áp dụng (Dưới đất)
            $table->timestamps();

            $table->foreign('product_id')
                  ->references('id')
                  ->on('warehouse_products')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_product_locations');
    }
};
