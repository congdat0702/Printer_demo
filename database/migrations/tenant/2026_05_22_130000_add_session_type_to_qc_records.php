<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::connection('tenant')->table('qc_records', function (Blueprint $table) {
            // 'production' = buổi làm thường | 'rework' = buổi sửa lỗi
            $table->enum('session_type', ['production', 'rework'])->default('production')->after('session_label');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->table('qc_records', function (Blueprint $table) {
            $table->dropColumn('session_type');
        });
    }
};
