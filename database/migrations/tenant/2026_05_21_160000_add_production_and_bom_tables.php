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
        // 1. Thêm cột type và quantity vào bảng warehouse_products
        Schema::table('warehouse_products', function (Blueprint $table) {
            $table->string('type', 50)->default('material')->after('category_id'); // material, semi_finished, finished
            $table->decimal('quantity', 12, 2)->default(0.00)->after('type');
        });

        // 2. Tạo bảng warehouse_product_boms để định mức nguyên vật liệu
        Schema::create('warehouse_product_boms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('component_id');
            $table->decimal('quantity', 12, 2)->default(1.00);
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('warehouse_products')->onDelete('cascade');
            $table->foreign('component_id')->references('id')->on('warehouse_products')->onDelete('cascade');
        });

        // 3. Tạo bảng warehouse_production_logs để lưu lịch sử sản xuất
        Schema::create('warehouse_production_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->decimal('quantity', 12, 2);
            $table->json('consumed_details')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('warehouse_products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_production_logs');
        Schema::dropIfExists('warehouse_product_boms');
        Schema::table('warehouse_products', function (Blueprint $table) {
            $table->dropColumn(['type', 'quantity']);
        });
    }
};
