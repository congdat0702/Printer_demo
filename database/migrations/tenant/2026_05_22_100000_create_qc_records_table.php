<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::connection('tenant')->create('qc_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_order_step_id')
                ->constrained('production_order_steps')
                ->onDelete('cascade');
            $table->unsignedInteger('passed_qty')->default(0);
            $table->unsignedInteger('failed_qty')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('qc_records');
    }
};
