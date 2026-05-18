<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouse_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('category_id');
            $table->string('zone', 50); // Khu vực (A, B, C)
            $table->string('shelf', 50); // Kệ (1, 2, 3)
            $table->integer('compartment')->default(1); // Ngăn (1, 2, 3)
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('warehouse_categories')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_products');
    }
};
