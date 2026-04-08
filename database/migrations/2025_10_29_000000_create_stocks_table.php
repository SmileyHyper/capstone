<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_id');
            $table->unsignedBigInteger('sale_id')->nullable();
            $table->integer('previous_stock');
            $table->integer('quantity_sold');
            $table->integer('stocks_left');
            $table->timestamps();

            $table->foreign('inventory_id')->references('id')->on('inventory')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('sale_id')->references('id')->on('sales')->cascadeOnUpdate()->nullOnDelete();

            $table->index(['inventory_id']);
            $table->index(['sale_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};


