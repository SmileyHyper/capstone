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
        // Adjust batch_number column if it exists
        if (Schema::hasColumn('items', 'batch_number')) {
            Schema::table('items', function (Blueprint $table) {
                // Modify the column to ensure proper length and indexing
                $table->string('batch_number', 50)->nullable()->change();
            });
        } else {
            // Add the column if it doesn't exist
            Schema::table('items', function (Blueprint $table) {
                $table->string('batch_number', 50)->nullable()->after('expiration_date');
                $table->index('batch_number');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optionally remove the column if needed
        // Schema::table('items', function (Blueprint $table) {
        //     $table->dropIndex(['batch_number']);
        //     $table->dropColumn('batch_number');
        // });
    }
};

