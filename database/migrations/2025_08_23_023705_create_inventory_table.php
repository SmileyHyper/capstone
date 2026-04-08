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
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('barcode')->unique();
            $table->string('sku')->unique();
            $table->string('category');
            $table->string('brand')->nullable();
            $table->string('unit')->default('piece'); // piece, kg, liter, etc.
            $table->decimal('cost_price', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->integer('current_stock');
            $table->integer('minimum_stock')->default(10);
            $table->integer('maximum_stock')->nullable();
            $table->date('expiration_date')->nullable();
            $table->string('supplier')->nullable();
            $table->string('location')->nullable(); // warehouse location
            $table->string('status')->default('active'); // active, inactive, discontinued
            $table->string('image_path')->nullable();
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['barcode', 'sku']);
            $table->index('category');
            $table->index('expiration_date');
            $table->index('current_stock');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};
