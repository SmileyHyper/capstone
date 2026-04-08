<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id')->nullable();
            $table->unsignedBigInteger('inventory_id')->nullable();
            $table->string('product_name');
            $table->string('category')->nullable();
            $table->integer('stocks_left')->default(0);
            $table->string('batch_number', 50)->nullable();
            $table->date('expiration_date')->nullable();
            $table->string('action')->default('added'); // added, merged, updated, deducted
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('items')->nullOnDelete();
            $table->foreign('inventory_id')->references('id')->on('inventory')->nullOnDelete();
            $table->index(['inventory_id', 'created_at']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items_logs');
    }
};

