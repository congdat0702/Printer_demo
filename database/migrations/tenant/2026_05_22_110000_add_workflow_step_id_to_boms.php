<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::connection('tenant')->hasTable('warehouse_product_boms')) {
            Schema::connection('tenant')->table('warehouse_product_boms', function (Blueprint $table) {
                if (!Schema::connection('tenant')->hasColumn('warehouse_product_boms', 'workflow_step_id')) {
                    $table->unsignedBigInteger('workflow_step_id')->nullable()->after('component_id');
                    $table->foreign('workflow_step_id')
                        ->references('id')
                        ->on('workflow_steps')
                        ->onDelete('cascade');
                }
            });
        }

        if (Schema::connection('tenant')->hasTable('bom_items')) {
            Schema::connection('tenant')->table('bom_items', function (Blueprint $table) {
                if (!Schema::connection('tenant')->hasColumn('bom_items', 'workflow_step_id')) {
                    $table->unsignedBigInteger('workflow_step_id')->nullable()->after('component_id');
                    $table->foreign('workflow_step_id')
                        ->references('id')
                        ->on('workflow_steps')
                        ->onDelete('cascade');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('warehouse_product_boms')) {
            Schema::connection('tenant')->table('warehouse_product_boms', function (Blueprint $table) {
                if (Schema::connection('tenant')->hasColumn('warehouse_product_boms', 'workflow_step_id')) {
                    $table->dropForeign(['workflow_step_id']);
                    $table->dropColumn('workflow_step_id');
                }
            });
        }

        if (Schema::connection('tenant')->hasTable('bom_items')) {
            Schema::connection('tenant')->table('bom_items', function (Blueprint $table) {
                if (Schema::connection('tenant')->hasColumn('bom_items', 'workflow_step_id')) {
                    $table->dropForeign(['workflow_step_id']);
                    $table->dropColumn('workflow_step_id');
                }
            });
        }
    }
};
