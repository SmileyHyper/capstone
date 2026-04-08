<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inventory;

class ListInventoryItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:list 
                            {--status= : Filter by status (active, inactive, discontinued)}
                            {--low-stock : Show only low stock items}
                            {--expiring : Show only items expiring soon}
                            {--limit=10 : Number of items to display}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List inventory items with optional filters';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $query = Inventory::query();
        
        // Apply filters
        if ($status = $this->option('status')) {
            $query->where('status', $status);
        }
        
        if ($this->option('low-stock')) {
            $query->where('current_stock', '<=', 5);
        }
        
        if ($this->option('expiring')) {
            $query->where('expiration_date', '<=', now()->addDays(30))
                  ->where('expiration_date', '>=', now());
        }
        
        $limit = (int) $this->option('limit');
        $items = $query->orderBy('created_at', 'desc')->limit($limit)->get();
        
        if ($items->isEmpty()) {
            $this->info('No inventory items found matching the criteria.');
            return 0;
        }
        
        $this->info("📦 Inventory Items ({$items->count()} items)");
        $this->line('');
        
        $headers = ['ID', 'Name', 'Barcode', 'Cost Price', 'Selling Price', 'Stock', 'Status', 'Expires'];
        $rows = [];
        
        foreach ($items as $item) {
            $rows[] = [
                $item->id,
                $item->name,
                $item->barcode,
                '$' . number_format($item->cost_price, 2),
                '$' . number_format($item->selling_price, 2),
                $item->current_stock,
                $item->status,
                $item->expiration_date ? $item->expiration_date->format('Y-m-d') : 'N/A'
            ];
        }
        
        $this->table($headers, $rows);
        
        // Show summary statistics
        $totalItems = Inventory::count();
        $totalValue = Inventory::sum(\DB::raw('current_stock * cost_price'));
        $lowStockCount = Inventory::where('current_stock', '<=', 5)->count();
        $outOfStockCount = Inventory::where('current_stock', 0)->count();
        
        $this->line('');
        $this->info('📊 Summary Statistics:');
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Items', $totalItems],
                ['Total Value', '$' . number_format($totalValue, 2)],
                ['Low Stock Items', $lowStockCount],
                ['Out of Stock Items', $outOfStockCount],
            ]
        );
        
        return 0;
    }
}
