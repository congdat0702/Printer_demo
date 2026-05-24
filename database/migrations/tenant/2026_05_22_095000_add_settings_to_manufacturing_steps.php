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
        Schema::connection('tenant')->table('manufacturing_steps', function (Blueprint $table) {
            $table->json('settings_json')->nullable()->after('order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->table('manufacturing_steps', function (Blueprint $table) {
            $table->dropColumn('settings_json');
        });
    }
};
?>
