<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('warehouse_product_locations', function (Blueprint $table) {
            $table->unsignedBigInteger('location_id')->nullable()->after('product_id');
            $table->foreign('location_id')->references('id')->on('warehouse_locations')->onDelete('cascade');
            
            // To be safe, let's keep the old columns but make them nullable just in case. 
            // The existing schema has them as string not null. Let's make them nullable.
            $table->string('zone')->nullable()->change();
            $table->string('shelf')->nullable()->change();
            $table->integer('compartment')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('warehouse_product_locations', function (Blueprint $table) {
            $table->dropForeign(['location_id']);
            $table->dropColumn('location_id');
            
            $table->string('zone')->nullable(false)->change();
            $table->string('shelf')->nullable(false)->change();
            $table->integer('compartment')->nullable(false)->change();
        });
    }
};
