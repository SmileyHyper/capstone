<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inventory;
use Illuminate\Support\Facades\Validator;

class UpdateInventoryItem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:update 
                            {id : Inventory item ID}
                            {--name= : Item name}
                            {--barcode= : Item barcode}
                            {--cost-price= : Cost price}
                            {--selling-price= : Selling price}
                            {--current-stock= : Current stock quantity}
                            {--expiration-date= : Expiration date (YYYY-MM-DD)}
                            {--status= : Status (active, inactive, discontinued)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update an existing inventory item';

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

        $this->info("Updating inventory item: {$inventory->name} (ID: {$id})");
        
        // Show current values
        $this->table(
            ['Field', 'Current Value'],
            [
                ['Name', $inventory->name],
                ['Barcode', $inventory->barcode],
                ['Cost Price', '$' . number_format($inventory->cost_price, 2)],
                ['Selling Price', '$' . number_format($inventory->selling_price, 2)],
                ['Current Stock', $inventory->current_stock],
                ['Expiration Date', $inventory->expiration_date ?: 'N/A'],
                ['Status', $inventory->status],
            ]
        );

        // Get updated data
        $data = [
            'name' => $this->option('name') ?: $this->ask('Item Name', $inventory->name),
            'barcode' => $this->option('barcode') ?: $this->ask('Barcode', $inventory->barcode),
            'cost_price' => $this->option('cost-price') ?: $this->ask('Cost Price', $inventory->cost_price),
            'selling_price' => $this->option('selling-price') ?: $this->ask('Selling Price', $inventory->selling_price),
            'current_stock' => $this->option('current-stock') ?: $this->ask('Current Stock Quantity', $inventory->current_stock),
            'expiration_date' => $this->option('expiration-date') ?: $this->ask('Expiration Date (YYYY-MM-DD) - Optional', $inventory->expiration_date),
            'status' => $this->option('status') ?: $this->choice('Status', ['active', 'inactive', 'discontinued'], $inventory->status),
        ];

        // Validate data
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|unique:inventory,barcode,' . $id,
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'current_stock' => 'required|integer|min:0',
            'expiration_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,discontinued'
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->error('- ' . $error);
            }
            return 1;
        }

        // Update the inventory item
        try {
            $inventory->update([
                'name' => $data['name'],
                'barcode' => $data['barcode'],
                'cost_price' => $data['cost_price'],
                'selling_price' => $data['selling_price'],
                'current_stock' => $data['current_stock'],
                'expiration_date' => $data['expiration_date'] ?: null,
                'status' => $data['status']
            ]);

            $this->info('✅ Inventory item updated successfully!');
            $this->table(
                ['Field', 'New Value'],
                [
                    ['ID', $inventory->id],
                    ['Name', $inventory->name],
                    ['Barcode', $inventory->barcode],
                    ['Cost Price', '$' . number_format($inventory->cost_price, 2)],
                    ['Selling Price', '$' . number_format($inventory->selling_price, 2)],
                    ['Current Stock', $inventory->current_stock],
                    ['Expiration Date', $inventory->expiration_date ?: 'N/A'],
                    ['Status', $inventory->status],
                ]
            );

            return 0;
        } catch (\Exception $e) {
            $this->error('Failed to update inventory item: ' . $e->getMessage());
            return 1;
        }
    }
}
