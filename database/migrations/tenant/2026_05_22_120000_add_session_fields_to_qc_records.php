<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::connection('tenant')->table('qc_records', function (Blueprint $table) {
            // Số lượng đã làm trong buổi này (trước QC)
            $table->unsignedInteger('done_qty')->default(0)->after('production_order_step_id');
            // Nhãn buổi làm: "Buổi 1", "Ngày 22/05", v.v.
            $table->string('session_label')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->table('qc_records', function (Blueprint $table) {
            $table->dropColumn(['done_qty', 'session_label']);
        });
    }
};
