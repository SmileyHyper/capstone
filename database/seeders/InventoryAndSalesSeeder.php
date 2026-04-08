<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Inventory;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class InventoryAndSalesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data (except users) - only if tables exist
        $this->command->info('Clearing existing inventory and sales data...');
        
        if (Schema::hasTable('sale_items')) {
            DB::table('sale_items')->delete();
        }
        if (Schema::hasTable('sales')) {
            DB::table('sales')->delete();
        }
        if (Schema::hasTable('inventory')) {
            DB::table('inventory')->delete();
        }

        // Create or get admin and cashier users
        $this->command->info('Creating users...');
        
        $adminUser = User::where('email', 'admin@jeannelsstore.com')->first();
        if (!$adminUser) {
            $adminUser = User::create([
                'name' => 'Administrator',
                'email' => 'admin@jeannelsstore.com',
                'password' => bcrypt('password'), // Default password
                'role' => 'admin',
            ]);
            $this->command->info('Created admin user.');
        } else {
            $this->command->info('Admin user already exists.');
        }
        
        $cashierUser = User::where('email', 'cashier@jeannelsstore.com')->first();
        if (!$cashierUser) {
            $cashierUser = User::create([
                'name' => 'Cashier User',
                'email' => 'cashier@jeannelsstore.com',
                'password' => bcrypt('password'), 
                'role' => 'cashier',
            ]);
            $this->command->info('Created cashier user.');
        } else {
            $this->command->info('Cashier user already exists.');
        }
        
        // Use admin user for sales
        $adminUser = User::where('role', 'admin')->first() ?? $adminUser;

        // Categories and items data - using shorter names if needed
        $categoriesData = [
            [
                "category" => "Cooking Essentials",
                "items" => [
                    ["name" => "Sugar (White)", "variants" => ["Sugar (Brown)"]],
                    ["name" => "Salt"],
                    ["name" => "Cooking Oil", "variants" => ["Coconut Oil", "Vegetable Oil"]],
                    ["name" => "Soy Sauce (Silver Swan)", "variants" => ["Soy Sauce (Datu Puti)"]],
                    ["name" => "Vinegar (Datu Puti)", "variants" => ["Vinegar (Silver Swan)"]],
                    ["name" => "Ketchup (UFC)", "variants" => ["Ketchup (Tapa)"]],
                    ["name" => "Magic Sarap"],
                    ["name" => "Knorr Cubes (Chicken)", "variants" => ["Knorr Cubes (Pork)", "Knorr Cubes (Beef)", "Knorr Cubes (Sinigang)"]],
                    ["name" => "Ajinomoto"],
                    ["name" => "Del Monte Quick 'n Easy (Afritada)", "variants" => ["Del Monte Quick 'n Easy (Caldereta)"]]
                ]
            ],
            [
                "category" => "Canned Goods",
                "items" => [
                    ["name" => "Australian Corned Beef"],
                    ["name" => "Toyo"],
                    ["name" => "555 Corned Beef"],
                    ["name" => "Pure Foods Corned Beef"],
                    ["name" => "Holiday Pork & Beans"],
                    ["name" => "Chum"],
                    ["name" => "Argentina Meat Loaf", "variants" => ["Argentina Corned Beef"]],
                    ["name" => "Fiesta Corned Beef"],
                    ["name" => "Mega Sardines"],
                    ["name" => "CDO Corned Beef", "variants" => ["CDO Meat Loaf"]],
                    ["name" => "Ligo Sardines"],
                    ["name" => "Young's Town Sardines"],
                    ["name" => "Century Tuna"]
                ]
            ],
            [
                "category" => "Milk & Baby Needs",
                "items" => [
                    ["name" => "Bear Brand"],
                    ["name" => "Nido"],
                    ["name" => "Alaska"],
                    ["name" => "BonnaKid"],
                    ["name" => "Enfagrow"],
                    ["name" => "EQ Dry Diapers"],
                    ["name" => "Sweetbaby Diapers"],
                    ["name" => "Drypers Diapers"],
                    ["name" => "Baby Now Diapers"],
                    ["name" => "MamyPoko Diapers"],
                    ["name" => "Huggies"],
                    ["name" => "Pampers"],
                    ["name" => "Johnson's Baby Powder"],
                    ["name" => "Tender Care Baby Powder"],
                    ["name" => "Babyflo Baby Powder"],
                    ["name" => "Himalaya Baby Powder"]
                ]
            ],
            [
                "category" => "Frozen Goods",
                "items" => [
                    ["name" => "Hotdog"],
                    ["name" => "Longganisa"],
                    ["name" => "Squid Ball"],
                    ["name" => "Chicken Ham"]
                ]
            ],
            [
                "category" => "Alcoholic Drinks",
                "items" => [
                    ["name" => "Smirnoff"],
                    ["name" => "San Miguel Pilsen"],
                    ["name" => "The Bar"],
                    ["name" => "Tanduay Select"],
                    ["name" => "Tanduay Jr"],
                    ["name" => "Fundador"],
                    ["name" => "Primera"],
                    ["name" => "1512"]
                ]
            ],
            [
                "category" => "Snacks & Light Meals",
                "subcategories" => [
                    [
                        "subcategory" => "Chips and Crackers",
                        "items" => [
                            ["name" => "Piattos"],
                            ["name" => "Oishi"],
                            ["name" => "Jack n' Jill Chips"],
                            ["name" => "Nova"],
                            ["name" => "Chippy"]
                        ]
                    ],
                    [
                        "subcategory" => "Candies and Chewing Gum",
                        "items" => [
                            ["name" => "White Rabbit"],
                            ["name" => "Snowbear"],
                            ["name" => "Judge"],
                            ["name" => "Kopiko"],
                            ["name" => "Maxx"],
                            ["name" => "Mentos"],
                            ["name" => "Fruittella"]
                        ]
                    ],
                    [
                        "subcategory" => "Biscuits and Cookies",
                        "items" => [
                            ["name" => "Skyflakes"],
                            ["name" => "Magic Flakes"],
                            ["name" => "Hansel"],
                            ["name" => "Tiger"],
                            ["name" => "Presto"],
                            ["name" => "Rebisco"],
                            ["name" => "Dewberry"],
                            ["name" => "Bingo"]
                        ]
                    ],
                    [
                        "subcategory" => "Instant Noodles",
                        "items" => [
                            ["name" => "Pancit Canton (Original)", "variants" => ["Pancit Canton (Kalamansi)", "Pancit Canton (Hot Chili)"]],
                            ["name" => "Lucky Me! Beef", "variants" => ["Lucky Me! Chicken"]],
                            ["name" => "Quick Chow"],
                            ["name" => "Cup Noodles"]
                        ]
                    ]
                ]
            ]
        ];

        // Collect all items
        $allItems = [];
        foreach ($categoriesData as $catData) {
            if (isset($catData['items'])) {
                foreach ($catData['items'] as $item) {
                    $allItems[] = [
                        'name' => $item['name'],
                        'category' => $catData['category'],
                        'subcategory' => null,
                        'variants' => $item['variants'] ?? []
                    ];
                    // Add variants
                    if (isset($item['variants'])) {
                        foreach ($item['variants'] as $variant) {
                            $allItems[] = [
                                'name' => $variant,
                                'category' => $catData['category'],
                                'subcategory' => null,
                                'variants' => []
                            ];
                        }
                    }
                }
            }
            if (isset($catData['subcategories'])) {
                foreach ($catData['subcategories'] as $subCatData) {
                    foreach ($subCatData['items'] as $item) {
                        $allItems[] = [
                            'name' => $item['name'],
                            'category' => $catData['category'],
                            'subcategory' => $subCatData['subcategory'],
                            'variants' => $item['variants'] ?? []
                        ];
                        // Add variants
                        if (isset($item['variants'])) {
                            foreach ($item['variants'] as $variant) {
                                $allItems[] = [
                                    'name' => $variant,
                                    'category' => $catData['category'],
                                    'subcategory' => $subCatData['subcategory'],
                                    'variants' => []
                                ];
                            }
                        }
                    }
                }
            }
        }

        // Limit to 75 items
        $selectedItems = array_slice($allItems, 0, 75);

        $this->command->info('Generating ' . count($selectedItems) . ' inventory items...');
        $inventories = [];

        foreach ($selectedItems as $itemData) {
            // Determine stock levels - create variety
            $stockType = rand(1, 100);
            
            if ($stockType <= 10) {
                // 10% out of stock
                $currentStock = 0;
                $minimumStock = rand(5, 20);
            } elseif ($stockType <= 30) {
                // 20% low stock (1-5 units)
                $minimumStock = rand(5, 20);
                $currentStock = rand(1, 5);
            } elseif ($stockType <= 50) {
                // 20% near minimum (minimum to minimum+10)
                $minimumStock = rand(5, 20);
                $currentStock = rand($minimumStock, $minimumStock + 10);
            } else {
                // 50% well stocked
                $minimumStock = rand(5, 25);
                $currentStock = rand($minimumStock + 10, 100);
            }

            // Price generation (Philippine Peso)
            $baseCost = rand(500, 50000) / 100; // ₱5.00 to ₱500.00
            $costPrice = round($baseCost, 2);
            $markup = rand(20, 50) / 100; // 20-50% markup
            $sellingPrice = round($costPrice * (1 + $markup), 2);

            // Expiration date (50% chance of having expiration, some expired, some soon, some far)
            $expirationDate = null;
            if (rand(0, 1) == 1) {
                $expiryType = rand(1, 100);
                if ($expiryType <= 5) {
                    // 5% expired
                    $expirationDate = Carbon::now()->subDays(rand(1, 30));
                } elseif ($expiryType <= 20) {
                    // 15% expiring soon (within 7 days)
                    $expirationDate = Carbon::now()->addDays(rand(1, 7));
                } elseif ($expiryType <= 40) {
                    // 20% expiring within 30 days
                    $expirationDate = Carbon::now()->addDays(rand(8, 30));
                } else {
                    // 60% far future
                    $expirationDate = Carbon::now()->addDays(rand(31, 365));
                }
            }

            // Use Eloquent model which will handle fillable attributes automatically
            try {
                $inventory = new Inventory();
                $inventory->name = $itemData['name'];
                $inventory->barcode = str_pad(rand(1000000000000, 9999999999999), 13, '0', STR_PAD_LEFT);
                $inventory->category = $itemData['category'];
                $inventory->current_stock = $currentStock;
                $inventory->cost_price = $costPrice;
                $inventory->selling_price = $sellingPrice;
                $inventory->expiration_date = $expirationDate;
                $inventory->status = 'active';
                
                // Set optional fields if they exist in fillable
                if (in_array('minimum_stock', $inventory->getFillable())) {
                    $inventory->minimum_stock = $minimumStock;
                }
                if (in_array('maximum_stock', $inventory->getFillable())) {
                    $inventory->maximum_stock = rand(50, 200);
                }
                if (in_array('supplier', $inventory->getFillable())) {
                    $inventory->supplier = 'Supplier ' . rand(1, 10);
                }
                if (in_array('subcategory', $inventory->getFillable()) && !empty($itemData['subcategory'])) {
                    $inventory->subcategory = $itemData['subcategory'];
                }
                if (in_array('unit', $inventory->getFillable())) {
                    $inventory->unit = 'piece';
                }
                
                $inventory->save();
            } catch (\Exception $e) {
                $this->command->warn("Failed to create item: {$itemData['name']} - " . $e->getMessage());
                continue; // Skip this item and continue
            }

            $inventories[] = $inventory;
        }

        $this->command->info('Generated ' . count($inventories) . ' inventory items.');

        // Generate sales data for the last 90 days
        $this->command->info('Generating historical sales data for 90 days...');
        $startDate = Carbon::now()->subDays(90);
        $endDate = Carbon::now();
        $salesCount = 0;

        // Create sales with realistic patterns
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            // More sales on weekdays, less on weekends
            $dayOfWeek = $date->dayOfWeek;
            $baseSalesPerDay = $dayOfWeek >= 5 ? rand(2, 6) : rand(5, 15); // Weekend: 2-6, Weekday: 5-15

            for ($saleNum = 0; $saleNum < $baseSalesPerDay; $saleNum++) {
                $sale = Sale::create([
                    'user_id' => $adminUser->id,
                    'customer_name' => rand(0, 1) ? 'Customer ' . Str::random(5) : null,
                    'payment_method' => collect(['cash', 'card', 'cash'])->random(),
                    'created_at' => $date->copy()->addHours(rand(8, 20))->addMinutes(rand(0, 59)),
                    'updated_at' => $date->copy()->addHours(rand(8, 20))->addMinutes(rand(0, 59)),
                ]);

                $subtotal = 0;
                $itemCount = rand(1, 8);
                $selectedInventories = collect($inventories)->random(min($itemCount, count($inventories)));

                foreach ($selectedInventories as $inventory) {
                    // Some items sell more frequently
                    $quantity = rand(1, $inventory->current_stock > 0 ? min(5, $inventory->current_stock) : 3);
                    $lineTotal = round($inventory->selling_price * $quantity, 2);
                    $subtotal += $lineTotal;

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'inventory_id' => $inventory->id,
                        'name' => $inventory->name,
                        'barcode' => $inventory->barcode,
                        'quantity' => $quantity,
                        'unit_price' => $inventory->selling_price,
                        'line_total' => $lineTotal,
                        'created_at' => $sale->created_at,
                        'updated_at' => $sale->created_at,
                    ]);
                }

                $discount = rand(0, 1) ? round($subtotal * (rand(5, 15) / 100), 2) : 0;
                $tax = round($subtotal * 0.12, 2); // 12% tax
                $total = round($subtotal - $discount + $tax, 2);

                $sale->subtotal = $subtotal;
                $sale->discount = $discount;
                $sale->tax = $tax;
                $sale->total = $total;
                $sale->cash_tendered = round($total + rand(0, 50), 2);
                $sale->change_due = round($sale->cash_tendered - $total, 2);
                $sale->save();

                $salesCount++;
            }
        }

        $this->command->info("Generated $salesCount sales with historical data.");
        $this->command->info('✓ Seeding completed successfully!');
    }
}
