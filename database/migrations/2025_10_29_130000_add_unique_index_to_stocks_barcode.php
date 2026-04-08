<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stocks') && Schema::hasColumn('stocks', 'barcode')) {
            // Consolidate duplicates: keep the most recent row, sum quantity_sold, and update latest values
            $duplicates = DB::table('stocks')
                ->select('barcode', DB::raw('COUNT(*) as c'))
                ->whereNotNull('barcode')
                ->groupBy('barcode')
                ->having('c', '>', 1)
                ->pluck('barcode');

            foreach ($duplicates as $barcode) {
                $rows = DB::table('stocks')
                    ->where('barcode', $barcode)
                    ->orderByDesc('id')
                    ->get();

                if ($rows->count() <= 1) {
                    continue;
                }

                $keeper = $rows->first();
                $sumQty = $rows->sum('quantity_sold');

                // Prefer latest values from keeper; update aggregated quantity_sold
                DB::table('stocks')
                    ->where('id', $keeper->id)
                    ->update([
                        'quantity_sold' => (int) $sumQty,
                        'previous_stock' => (int) $keeper->previous_stock,
                        'stocks_left' => (int) $keeper->stocks_left,
                        'inventory_id' => $keeper->inventory_id,
                        'sale_id' => $keeper->sale_id,
                        'name' => $keeper->name,
                    ]);

                // Delete all other duplicates
                $idsToDelete = $rows->pluck('id')->filter(fn ($id) => $id !== $keeper->id)->all();
                if (!empty($idsToDelete)) {
                    DB::table('stocks')->whereIn('id', $idsToDelete)->delete();
                }
            }

            Schema::table('stocks', function (Blueprint $table) {
                // Enforce uniqueness of barcode to keep a single row per barcode
                $table->unique('barcode', 'stocks_barcode_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stocks')) {
            Schema::table('stocks', function (Blueprint $table) {
                // Drop named unique index if exists
                $table->dropUnique('stocks_barcode_unique');
            });
        }
    }
};


