<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warehouse_products', function (Blueprint $table) {
            // Cho phép category_id null (không bắt buộc danh mục nữa)
            $table->unsignedBigInteger('category_id')->nullable()->change();
            // Cho phép zone và shelf là chuỗi rỗng / null
            $table->string('zone', 50)->default('')->change();
            $table->string('shelf', 50)->default('')->change();
            $table->integer('compartment')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('warehouse_products', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable(false)->change();
        });
    }
};
