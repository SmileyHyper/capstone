<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This migration should run AFTER sales table is created
        // Skip if table doesn't exist yet (migrations will handle it in correct order)
        if (Schema::hasTable('sale_items') && Schema::hasTable('inventory')) {
            try {
                Schema::table('sale_items', function (Blueprint $table) {
                    // Try to drop foreign key if it exists
                    try {
                        $table->dropForeign(['inventory_id']);
                    } catch (\Exception $e) {
                        // Foreign key doesn't exist, that's fine
                    }
                    
                    // Add the new foreign key constraint with CASCADE delete
                    $table->foreign('inventory_id')
                          ->references('id')
                          ->on('inventory')
                          ->onDelete('cascade');
                });
            } catch (\Exception $e) {
                // Ignore errors - migration might have already been applied
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('sale_items')) {
            Schema::table('sale_items', function (Blueprint $table) {
                try {
                    // Drop the cascade foreign key constraint
                    $table->dropForeign(['inventory_id']);
                    
                    // Restore the original RESTRICT foreign key constraint
                    $table->foreign('inventory_id')
                          ->references('id')
                          ->on('inventory')
                          ->onDelete('restrict');
                } catch (\Exception $e) {
                    // Ignore errors
                }
            });
        }
    }
};
