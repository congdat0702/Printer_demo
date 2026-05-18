<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warehouse_products', function (Blueprint $table) {
            if (Schema::hasColumn('warehouse_products', 'location_image')) {
                $table->dropColumn('location_image');
            }
            $table->text('location_images')->nullable()->after('images');
        });
    }

    public function down(): void
    {
        Schema::table('warehouse_products', function (Blueprint $table) {
            if (Schema::hasColumn('warehouse_products', 'location_images')) {
                $table->dropColumn('location_images');
            }
            $table->string('location_image')->nullable()->after('images');
        });
    }
};
