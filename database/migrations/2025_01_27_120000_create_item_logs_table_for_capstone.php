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
        Schema::create('item_logs', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number')->nullable();
            $table->string('product_name');
            $table->string('barcode')->nullable();
            $table->integer('stocks_left')->default(0);
            $table->integer('stocks')->default(0);
            $table->date('date');
            $table->timestamps();

            // Add indexes for better query performance
            $table->index('batch_number');
            $table->index('product_name');
            $table->index('barcode');
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_logs');
    }
};

