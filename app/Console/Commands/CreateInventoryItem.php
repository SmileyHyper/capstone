<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inventory;
use Illuminate\Support\Facades\Validator;

class CreateInventoryItem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:create 
                            {--name= : Item name}
                            {--barcode= : Item barcode}
                            {--cost-price= : Cost price}
                            {--selling-price= : Selling price}
                            {--current-stock= : Current stock quantity}
                            {--expiration-date= : Expiration date (YYYY-MM-DD)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new inventory item';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating a new inventory item...');
        
        // Get input data
        $data = [
            'name' => $this->option('name') ?: $this->ask('Item Name'),
            'barcode' => $this->option('barcode') ?: $this->ask('Barcode'),
            'cost_price' => $this->option('cost-price') ?: $this->ask('Cost Price'),
            'selling_price' => $this->option('selling-price') ?: $this->ask('Selling Price'),
            'current_stock' => $this->option('current-stock') ?: $this->ask('Current Stock Quantity'),
            'expiration_date' => $this->option('expiration-date') ?: $this->ask('Expiration Date (YYYY-MM-DD) - Optional', ''),
        ];

        // Validate data
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|unique:inventory,barcode',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'current_stock' => 'required|integer|min:0',
            'expiration_date' => 'nullable|date|after:today'
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->error('- ' . $error);
            }
            return 1;
        }

        // Create the inventory item
        try {
            $inventory = Inventory::create([
                'name' => $data['name'],
                'barcode' => $data['barcode'],
                'cost_price' => $data['cost_price'],
                'selling_price' => $data['selling_price'],
                'current_stock' => $data['current_stock'],
                'expiration_date' => $data['expiration_date'] ?: null,
                'status' => 'active'
            ]);

            $this->info('✅ Inventory item created successfully!');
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
                ]
            );

            return 0;
        } catch (\Exception $e) {
            $this->error('Failed to create inventory item: ' . $e->getMessage());
            return 1;
        }
    }
}
