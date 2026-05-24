<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::connection('tenant')->hasTable('warehouse_products')) {
            Schema::connection('tenant')->table('warehouse_products', function (Blueprint $table) {
                if (!Schema::connection('tenant')->hasColumn('warehouse_products', 'is_bom_only')) {
                    $table->boolean('is_bom_only')->default(false)->after('type');
                }
                if (!Schema::connection('tenant')->hasColumn('warehouse_products', 'formula')) {
                    $table->string('formula', 255)->nullable()->after('is_bom_only');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('warehouse_products')) {
            Schema::connection('tenant')->table('warehouse_products', function (Blueprint $table) {
                if (Schema::connection('tenant')->hasColumn('warehouse_products', 'is_bom_only')) {
                    $table->dropColumn('is_bom_only');
                }
                if (Schema::connection('tenant')->hasColumn('warehouse_products', 'formula')) {
                    $table->dropColumn('formula');
                }
            });
        }
    }
};
