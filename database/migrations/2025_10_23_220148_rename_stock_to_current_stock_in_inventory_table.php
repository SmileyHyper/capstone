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
        Schema::table('inventory', function (Blueprint $table) {
            // Check if 'stock' column exists and rename it to 'current_stock'
            if (Schema::hasColumn('inventory', 'stock')) {
                $table->renameColumn('stock', 'current_stock');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory', function (Blueprint $table) {
            // Rename back to 'stock' if needed
            if (Schema::hasColumn('inventory', 'current_stock')) {
                $table->renameColumn('current_stock', 'stock');
            }
        });
    }
};
