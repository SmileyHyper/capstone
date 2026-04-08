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
        Schema::create('item_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_id');
            $table->string('batch_number')->nullable();
            $table->date('expiration_date')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('remaining_quantity')->default(0);
            $table->date('manufacturing_date')->nullable();
            $table->decimal('cost_price', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('active'); // active, expired, sold_out
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('inventory_id')->references('id')->on('inventory')->onDelete('cascade');
            
            // Indexes for better performance
            $table->index('inventory_id');
            $table->index('batch_number');
            $table->index('expiration_date');
            $table->index('status');
            $table->index(['inventory_id', 'expiration_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_batches');
    }
};

