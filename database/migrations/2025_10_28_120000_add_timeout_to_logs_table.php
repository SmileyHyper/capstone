<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logs', function (Blueprint $table) {
            if (!Schema::hasColumn('logs', 'time_out')) {
                $table->timestamp('time_out')->nullable()->after('time_in');
            }
            if (!Schema::hasColumn('logs', 'total_sales')) {
                $table->decimal('total_sales', 12, 2)->nullable()->after('time_out');
            }
        });
    }

    public function down(): void
    {
        Schema::table('logs', function (Blueprint $table) {
            if (Schema::hasColumn('logs', 'total_sales')) {
                $table->dropColumn('total_sales');
            }
            if (Schema::hasColumn('logs', 'time_out')) {
                $table->dropColumn('time_out');
            }
        });
    }
};


