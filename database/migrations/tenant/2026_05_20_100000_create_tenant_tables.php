<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('warehouse_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('warehouse_categories')->onDelete('cascade');
        });

        Schema::create('warehouse_locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('warehouse_locations')->onDelete('cascade');
        });

        Schema::create('warehouse_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('name');
            // Legacy columns (keeping for model compatibility if needed)
            $table->string('zone')->nullable();
            $table->string('shelf')->nullable();
            $table->integer('compartment')->nullable();
            $table->json('images')->nullable();
            $table->json('location_images')->nullable();
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('warehouse_categories')->onDelete('set null');
        });

        Schema::create('warehouse_product_locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('location_id')->nullable();
            // Legacy columns
            $table->string('zone')->nullable();
            $table->string('shelf')->nullable();
            $table->integer('compartment')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('warehouse_products')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('warehouse_locations')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('warehouse_product_locations');
        Schema::dropIfExists('warehouse_products');
        Schema::dropIfExists('warehouse_locations');
        Schema::dropIfExists('warehouse_categories');
    }
};
