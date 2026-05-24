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
        // Add code column to warehouse_products if not exists
        if (!Schema::connection('tenant')->hasColumn('warehouse_products', 'code')) {
            Schema::connection('tenant')->table('warehouse_products', function (Blueprint $table) {
                $table->string('code', 50)->nullable()->after('name');
            });
        }

        // Create simple_production_orders table
        Schema::connection('tenant')->create('simple_production_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->unsignedBigInteger('product_id');
            $table->unsignedInteger('quantity');
            $table->string('status', 50)->default('pending'); // pending, completed, cancelled
            $table->json('bom_snapshot')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('warehouse_products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('simple_production_orders');
        if (Schema::connection('tenant')->hasColumn('warehouse_products', 'code')) {
            Schema::connection('tenant')->table('warehouse_products', function (Blueprint $table) {
                $table->dropColumn('code');
            });
        }
    }
};
