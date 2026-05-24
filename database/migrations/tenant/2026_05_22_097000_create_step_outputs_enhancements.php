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
        Schema::connection('tenant')->table('step_outputs', function (Blueprint $table) {
            $table->enum('output_type', ['GOOD', 'SCRAP', 'REWORK', 'BYPRODUCT'])
                ->default('GOOD')
                ->after('defect_qty');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->table('step_outputs', function (Blueprint $table) {
            $table->dropColumn('output_type');
        });
    }
};
?>
