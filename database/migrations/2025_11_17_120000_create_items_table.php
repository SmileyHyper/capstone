<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_id')->nullable();
            $table->string('product_name');
            $table->string('category')->nullable();
            $table->unsignedInteger('stocks_left')->default(0);
            $table->date('expiration_date')->nullable();
            $table->timestamps();

            $table->foreign('inventory_id')->references('id')->on('inventory')->nullOnDelete();
            $table->index(['inventory_id', 'product_name']);
            $table->index(['category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};


