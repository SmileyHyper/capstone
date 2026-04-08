<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inventory;

class DeleteInventoryItem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:delete 
                            {id : Inventory item ID}
                            {--force : Force delete without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete an inventory item';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $id = $this->argument('id');
        
        // Find the inventory item
        $inventory = Inventory::find($id);
        
        if (!$inventory) {
            $this->error("❌ Inventory item with ID {$id} not found!");
            return 1;
        }

        // Show item details
        $this->info("Item to be deleted:");
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $inventory->id],
                ['Name', $inventory->name],
                ['Barcode', $inventory->barcode],
                ['Cost Price', '$' . number_format($inventory->cost_price, 2)],
                ['Selling Price', '$' . number_format($inventory->selling_price, 2)],
                ['Current Stock', $inventory->current_stock],
                ['Expiration Date', $inventory->expiration_date ?: 'N/A'],
                ['Status', $inventory->status],
                ['Created At', $inventory->created_at->format('Y-m-d H:i:s')],
            ]
        );

        // Confirm deletion
        if (!$this->option('force')) {
            if (!$this->confirm("⚠️  Are you sure you want to delete this inventory item? This action cannot be undone.")) {
                $this->info('❌ Deletion cancelled.');
                return 0;
            }
        }

        // Delete the inventory item
        try {
            $inventory->delete();
            $this->info("✅ Inventory item '{$inventory->name}' (ID: {$id}) deleted successfully!");
            return 0;
        } catch (\Exception $e) {
            $this->error('Failed to delete inventory item: ' . $e->getMessage());
            return 1;
        }
    }
}
