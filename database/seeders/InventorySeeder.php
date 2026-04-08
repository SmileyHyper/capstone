<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use Carbon\Carbon;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inventoryItems = [
            [
                'name' => 'Coca Cola 330ml',
                'barcode' => '1234567890123',
                'category' => 'non_perishable',
                'cost_price' => 15.00,
                'selling_price' => 25.00,
                'current_stock' => 50,
                'expiration_date' => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pepsi 330ml',
                'barcode' => '1234567890124',
                'category' => 'non_perishable',
                'cost_price' => 15.00,
                'selling_price' => 25.00,
                'current_stock' => 45,
                'expiration_date' => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bread Loaf',
                'barcode' => '1234567890125',
                'category' => 'perishable',
                'cost_price' => 35.00,
                'selling_price' => 50.00,
                'current_stock' => 20,
                'expiration_date' => Carbon::now()->addDays(3),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Milk 1L',
                'barcode' => '1234567890126',
                'category' => 'perishable',
                'cost_price' => 45.00,
                'selling_price' => 65.00,
                'current_stock' => 15,
                'expiration_date' => Carbon::now()->addDays(5),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rice 5kg',
                'barcode' => '1234567890127',
                'category' => 'non_perishable',
                'cost_price' => 180.00,
                'selling_price' => 250.00,
                'current_stock' => 30,
                'expiration_date' => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cooking Oil 1L',
                'barcode' => '1234567890128',
                'category' => 'non_perishable',
                'cost_price' => 85.00,
                'selling_price' => 120.00,
                'current_stock' => 25,
                'expiration_date' => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chicken Breast 1kg',
                'barcode' => '1234567890129',
                'category' => 'perishable',
                'cost_price' => 120.00,
                'selling_price' => 180.00,
                'current_stock' => 8,
                'expiration_date' => Carbon::now()->addDays(2),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Eggs (Dozen)',
                'barcode' => '1234567890130',
                'category' => 'perishable',
                'cost_price' => 60.00,
                'selling_price' => 85.00,
                'current_stock' => 12,
                'expiration_date' => Carbon::now()->addDays(7),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Banana (per kg)',
                'barcode' => '1234567890131',
                'category' => 'perishable',
                'cost_price' => 25.00,
                'selling_price' => 40.00,
                'current_stock' => 3,
                'expiration_date' => Carbon::now()->addDays(1),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Apple (per kg)',
                'barcode' => '1234567890132',
                'category' => 'perishable',
                'cost_price' => 80.00,
                'selling_price' => 120.00,
                'current_stock' => 0,
                'expiration_date' => Carbon::now()->addDays(5),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($inventoryItems as $item) {
            Inventory::create($item);
        }

        $this->command->info('Sample inventory items created successfully!');
        $this->command->info('You can now test the barcode scanner with these barcodes:');
        $this->command->info('1234567890123 - Coca Cola 330ml');
        $this->command->info('1234567890124 - Pepsi 330ml');
        $this->command->info('1234567890125 - Bread Loaf');
        $this->command->info('1234567890126 - Milk 1L');
        $this->command->info('1234567890127 - Rice 5kg');
        $this->command->info('1234567890128 - Cooking Oil 1L');
        $this->command->info('1234567890129 - Chicken Breast 1kg');
        $this->command->info('1234567890130 - Eggs (Dozen)');
        $this->command->info('1234567890131 - Banana (per kg) - Low Stock');
        $this->command->info('1234567890132 - Apple (per kg) - Out of Stock');
    }
}
