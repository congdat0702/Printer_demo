<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::connection('tenant')->hasTable('warehouse_product_boms')) {
            Schema::connection('tenant')->table('warehouse_product_boms', function (Blueprint $table) {
                if (!Schema::connection('tenant')->hasColumn('warehouse_product_boms', 'formula')) {
                    $table->string('formula', 255)->nullable()->after('quantity');
                }
            });
        }

        if (Schema::connection('tenant')->hasTable('bom_items')) {
            Schema::connection('tenant')->table('bom_items', function (Blueprint $table) {
                if (!Schema::connection('tenant')->hasColumn('bom_items', 'formula')) {
                    $table->string('formula', 255)->nullable()->after('qty');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('warehouse_product_boms')) {
            Schema::connection('tenant')->table('warehouse_product_boms', function (Blueprint $table) {
                if (Schema::connection('tenant')->hasColumn('warehouse_product_boms', 'formula')) {
                    $table->dropColumn('formula');
                }
            });
        }

        if (Schema::connection('tenant')->hasTable('bom_items')) {
            Schema::connection('tenant')->table('bom_items', function (Blueprint $table) {
                if (Schema::connection('tenant')->hasColumn('bom_items', 'formula')) {
                    $table->dropColumn('formula');
                }
            });
        }
    }
};
