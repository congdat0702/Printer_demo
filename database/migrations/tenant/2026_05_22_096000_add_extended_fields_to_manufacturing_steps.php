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
            $table->unsignedInteger('duration')->nullable()->after('settings_json'); // duration in minutes
            $table->decimal('labor_cost', 12, 2)->nullable()->after('duration');
            $table->string('machine_name')->nullable()->after('labor_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->table('manufacturing_steps', function (Blueprint $table) {
            $table->dropColumn(['duration', 'labor_cost', 'machine_name']);
        });
    }
};
?>
