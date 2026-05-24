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
        // Workflow Templates table – defines a workflow for a specific product
        Schema::connection('tenant')->create('workflow_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('warehouse_products')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('workflow_templates');
    }
};
?>
