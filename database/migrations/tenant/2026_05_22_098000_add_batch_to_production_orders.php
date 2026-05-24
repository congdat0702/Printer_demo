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
        Schema::connection('tenant')->table('production_orders', function (Blueprint $table) {
            $table->string('batch_no')->unique()->after('status');
            $table->string('serial_no')->nullable()->after('batch_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->table('production_orders', function (Blueprint $table) {
            $table->dropColumn(['batch_no', 'serial_no']);
        });
    }
};
?>
