<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add inventory_id column if it doesn't exist
        if (!Schema::hasColumn('items_logs', 'inventory_id')) {
            Schema::table('items_logs', function (Blueprint $table) {
                $table->unsignedBigInteger('inventory_id')->nullable()->after('item_id');
                $table->foreign('inventory_id')->references('id')->on('inventory')->nullOnDelete();
            });
        }

        // Ensure batch_number column exists and is properly positioned
        if (!Schema::hasColumn('items_logs', 'batch_number')) {
            Schema::table('items_logs', function (Blueprint $table) {
                $table->string('batch_number', 50)->nullable()->after('expiration_date');
            });
        }

        // Ensure all required columns exist with correct types
        Schema::table('items_logs', function (Blueprint $table) {
            // Make sure product_name exists
            if (!Schema::hasColumn('items_logs', 'product_name')) {
                $table->string('product_name')->after('inventory_id');
            }
            
            // Make sure category exists
            if (!Schema::hasColumn('items_logs', 'category')) {
                $table->string('category')->nullable()->after('product_name');
            }
            
            // Make sure stocks_left exists
            if (!Schema::hasColumn('items_logs', 'stocks_left')) {
                $table->integer('stocks_left')->default(0)->after('category');
            }
            
            // Make sure expiration_date exists
            if (!Schema::hasColumn('items_logs', 'expiration_date')) {
                $table->date('expiration_date')->nullable()->after('stocks_left');
            }
            
            // Make sure action exists
            if (!Schema::hasColumn('items_logs', 'action')) {
                $table->string('action')->default('added')->after('batch_number');
            }
        });
    }

    public function down(): void
    {
        // Remove inventory_id foreign key and column
        if (Schema::hasColumn('items_logs', 'inventory_id')) {
            Schema::table('items_logs', function (Blueprint $table) {
                $table->dropForeign(['inventory_id']);
                $table->dropColumn('inventory_id');
            });
        }
    }
};

