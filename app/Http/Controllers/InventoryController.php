<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\CapstoneInventory;
use App\Models\ItemBatch;
use App\Models\ItemLog;
use App\Models\CapstoneItemLog;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $stock_filter = $request->input('stock_filter');
        $category = $request->input('category');
        $sort_by = $request->input('sort_by', 'created_at');
        $sort_direction = $request->input('sort_direction', 'desc');
        
        $inventoryQuery = Inventory::query();
        
        // Stock filter
        if ($stock_filter) {
            switch ($stock_filter) {
                case 'in_stock':
                    $inventoryQuery->where('current_stock', '>', 5);
                    break;
                case 'low_stock':
                    $inventoryQuery->where('current_stock', '<=', 5)->where('current_stock', '>', 0);
                    break;
                case 'out_of_stock':
                    $inventoryQuery->where('current_stock', 0);
                    break;
                case 'expiring_soon':
                    $inventoryQuery->where('expiration_date', '<=', now()->addDays(7))
                                  ->where('expiration_date', '>', now());
                    break;
            }
        }
        
        // Category filter
        if ($category) {
            $inventoryQuery->where('category', $category);
        }
        
        // Validate sort_by to prevent SQL injection
        $allowedSortFields = ['name', 'category', 'current_stock', 'selling_price', 'cost_price', 'created_at', 'expiration_date'];
        if (!in_array($sort_by, $allowedSortFields)) {
            $sort_by = 'created_at';
        }
        
        // Validate sort_direction
        $sort_direction = strtolower($sort_direction) === 'asc' ? 'asc' : 'desc';
        
        $inventory = $inventoryQuery->orderBy($sort_by, $sort_direction)->paginate(10);
        
        // Preserve filters in pagination links
        $appends = [];
        if ($stock_filter) {
            $appends['stock_filter'] = $stock_filter;
        }
        if ($category) {
            $appends['category'] = $category;
        }
        if ($sort_by !== 'created_at' || $sort_direction !== 'desc') {
            $appends['sort_by'] = $sort_by;
            $appends['sort_direction'] = $sort_direction;
        }
        if (!empty($appends)) {
            $inventory->appends($appends);
        }
        
        // Get unique categories for filter dropdown
        $categories = Inventory::whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        
        return view('inventory.index', compact('inventory', 'stock_filter', 'category', 'sort_by', 'sort_direction', 'categories'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'required|string', // allow merging when barcode exists
            'category' => 'required|string|max:255',
            'subcategory' => 'nullable|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'current_stock' => 'required|integer|min:0',
            'expiration_date' => 'required|date', // match UI: always required
            'supplier' => 'required|string|max:255',
        ]);

        // Always create a new item entry, even if a barcode already exists.
        $data = $request->only([
            'name', 'barcode', 'category', 'subcategory', 'cost_price', 'selling_price', 
            'current_stock', 'expiration_date', 'supplier'
        ]);
        
        // Detect existing columns in DB to avoid inserting unknown columns
        $columns = Schema::getColumnListing('inventory');

        // Set defaults for required fields that exist in database but not in form
        if (in_array('status', $columns) && !isset($data['status'])) {
            $data['status'] = 'active'; // Keep status for internal use, default to active
        }
        
        // Auto-generate SKU only if the column exists
        if (in_array('sku', $columns)) {
            if (empty($request->input('sku'))) {
                $data['sku'] = $data['barcode'] . '-' . microtime(true);
            } else {
                $data['sku'] = $request->input('sku');
            }
            // Ensure SKU uniqueness only if column exists
            while (Inventory::where('sku', $data['sku'])->exists()) {
                $data['sku'] = $data['barcode'] . '-' . microtime(true) . '-' . mt_rand(1000, 9999);
            }
        }
        
        // Set default minimum_stock only if column exists
        if (in_array('minimum_stock', $columns)) {
            $data['minimum_stock'] = $request->input('minimum_stock', 10);
        }

        // Filter only existing columns to be saved
        $data = array_intersect_key($data, array_flip($columns));

        $inventory = Inventory::create($data);

        // Get the next batch number for this specific product (name + barcode) from item_logs table
        // Batch numbers start from 1 and increment for each product with the same name and barcode
        $nextBatchNumber = 1;
        try {
            // Get the max batch number for products with the same name and barcode
            $maxBatchNumber = CapstoneItemLog::where('product_name', $inventory->name)
                ->where('barcode', $inventory->barcode)
                ->whereNotNull('batch_number')
                ->where('batch_number', '!=', '')
                ->pluck('batch_number')
                ->map(function($bn) {
                    // Convert to integer if numeric, return 0 otherwise
                    return is_numeric($bn) ? (int)$bn : 0;
                })
                ->filter(function($bn) {
                    return $bn > 0;
                });
            
            if ($maxBatchNumber->isNotEmpty()) {
                $nextBatchNumber = $maxBatchNumber->max() + 1;
            }
        } catch (\Throwable $e) {
            // If capstone table doesn't exist or has issues, start from 1
            Log::warning('Could not get max batch number from capstone item_logs', [
                'error' => $e->getMessage()
            ]);
            $nextBatchNumber = 1;
        }

        // Persist simplified record in items table for quick tracking
        try {
            $item = Item::create([
                'inventory_id' => $inventory->id,
                'product_name' => $inventory->name,
                'category' => $inventory->category,
                'stocks_left' => (int) $inventory->current_stock,
                'expiration_date' => $inventory->expiration_date,
            ]);
            
            // ItemLog will be created below in the main logging section
        } catch (\Throwable $e) {
            // Log error but don't block inventory creation
            Log::error('Failed to log item in items table', [
                'inventory_id' => $inventory->id,
                'product_name' => $inventory->name,
                'error' => $e->getMessage()
            ]);
        }
        
        // Log to items_logs table in default database - THIS IS CRITICAL AND MUST RUN
        // Use default database connection for reliability
        try {
            // Ensure ItemLog entry exists (it should from above, but create if needed)
            if (!isset($item)) {
                // If item creation failed, still create the log entry
                $item = null;
            }
            
            // Create or update ItemLog entry
            $itemLog = ItemLog::create([
                'item_id' => $item->id ?? null,
                'inventory_id' => $inventory->id,
                'product_name' => $inventory->name,
                'category' => $inventory->category,
                'stocks_left' => (int) $inventory->current_stock,
                'expiration_date' => $inventory->expiration_date,
                'batch_number' => (string) $nextBatchNumber,
                'action' => 'added',
            ]);

            $this->logCapstoneItemLog($inventory, $nextBatchNumber, (int) $inventory->current_stock);
            
            // Log success for debugging
            Log::info('Item logged successfully to items_logs table', [
                'inventory_id' => $inventory->id,
                'product_name' => $inventory->name,
                'batch_number' => $nextBatchNumber,
                'item_log_id' => $itemLog->id ?? null
            ]);
        } catch (\Throwable $e) {
            // Log error but don't block inventory creation
            Log::error('Failed to log item in items_logs table', [
                'inventory_id' => $inventory->id,
                'product_name' => $inventory->name,
                'batch_number' => $nextBatchNumber,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        $this->createCapstoneInventoryEntry($inventory, $nextBatchNumber);

        // Also add/update an initial stocks row capturing name, barcode, and current stock
        try {
            $current = Schema::hasColumn('inventory', 'current_stocks')
                ? (int) ($inventory->current_stocks ?? $inventory->current_stock)
                : (int) $inventory->current_stock;

            // Keep a single row per barcode; do not reset quantity_sold if already present
            $stock = Stock::firstOrNew(['barcode' => $inventory->barcode]);
            $stock->inventory_id = $inventory->id;
            $stock->name = $inventory->name;
            $stock->previous_stock = $current;
            if (!$stock->exists) {
                $stock->quantity_sold = 0;
            }
            $stock->stocks_left = $current;
            $stock->save();
        } catch (\Throwable $e) {
            // No-op: avoid blocking creation if optional log fails
        }

        return redirect()->route('inventory.index')->with('success', 'Inventory item created successfully!');
    }

    public function show(Inventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|unique:inventory,barcode,' . $inventory->id,
            'category' => 'required|string|max:255',
            'subcategory' => 'nullable|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'current_stock' => 'required|integer|min:0',
            'expiration_date' => 'nullable|date',
            'supplier' => 'required|string|max:255'
        ]);

        $data = $request->only([
            'name', 'barcode', 'category', 'subcategory', 'cost_price', 'selling_price', 
            'current_stock', 'expiration_date', 'supplier'
        ]);
        
        // Preserve existing SKU if not being updated
        if (!empty($request->input('sku'))) {
            $data['sku'] = $request->input('sku');
        }

        $inventory->update($data);
        
        // Log update action in items_logs table
        try {
            $latestItem = Item::where('inventory_id', $inventory->id)
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($latestItem) {
                ItemLog::create([
                    'item_id' => $latestItem->id,
                    'inventory_id' => $inventory->id,
                    'product_name' => $inventory->name,
                    'category' => $inventory->category,
                    'stocks_left' => (int) $inventory->current_stock,
                    'expiration_date' => $inventory->expiration_date,
                    'batch_number' => $latestItem->batch_number,
                    'action' => 'updated',
                ]);
            }
        } catch (\Throwable $e) {
            // Log error but don't block update
            Log::error('Failed to log inventory update', [
                'inventory_id' => $inventory->id,
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('inventory.index')->with('success', 'Inventory item updated successfully!');
    }

    public function destroy(Inventory $inventory)
    {
        try {
            // Check if there are any sales records for this item
            $salesCount = SaleItem::where('inventory_id', $inventory->id)->count();
            
            if ($salesCount > 0) {
                // If there are sales records, we'll still delete but warn the user
                $inventory->delete();
                return redirect()->route('inventory.index')->with('warning', 
                    "Inventory item '{$inventory->name}' deleted successfully! Note: This item had {$salesCount} sales record(s) which were also removed.");
            } else {
                // No sales records, safe to delete
                $inventory->delete();
                return redirect()->route('inventory.index')->with('success', 'Inventory item deleted successfully!');
            }
        } catch (\Exception $e) {
            return redirect()->route('inventory.index')->with('error', 
                'Failed to delete inventory item: ' . $e->getMessage());
        }
    }

    // Barcode scanning methods

    public function searchByBarcode(Request $request)
    {
        $barcode = $request->input('barcode');
        
        $inventory = Inventory::where('barcode', $barcode)->first();
        
        if ($inventory) {
            return response()->json([
                'success' => true,
                'inventory' => $inventory
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Item not found'
        ]);
    }

    public function checkBarcode($barcode)
    {
        $inventory = Inventory::where('barcode', $barcode)->first();
        
        if ($inventory) {
            return response()->json([
                'exists' => true,
                'item' => [
                    'name' => $inventory->name,
                    'current_stock' => $inventory->current_stock,
                    'cost_price' => $inventory->cost_price,
                    'selling_price' => $inventory->selling_price,
                    'category' => $inventory->category
                ]
            ]);
        }
        
        return response()->json([
            'exists' => false
        ]);
    }

    public function quickAdd(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);

        $inventory = Inventory::where('barcode', $request->barcode)->first();
        
        if (!$inventory) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ]);
        }

        $inventory->increment('current_stock', $request->quantity);
        $inventory->refresh();

        $this->incrementCapstoneInventoryStock($inventory, (int) $request->quantity);
        $this->logCapstoneItemLog($inventory, null, (int) $request->quantity);

        return response()->json([
            'success' => true,
            'message' => 'Stock updated successfully',
            'inventory' => $inventory
        ]);
    }

    // Dashboard statistics
    public function getDashboardStats()
    {
        $stats = [
            'total_items' => Inventory::count(),
            'total_value' => Inventory::sum(DB::raw('current_stock * cost_price')),
            'low_stock_count' => Inventory::lowStock()->count(),
            'expiring_soon_count' => Inventory::expiringSoon()->count(),
            'out_of_stock_count' => Inventory::where('current_stock', 0)->count(),
            'recent_items' => Inventory::orderBy('created_at', 'desc')->limit(5)->get(),
            'low_stock_items' => Inventory::lowStock()->limit(5)->get(),
            'expiring_items' => Inventory::expiringSoon()->limit(5)->get()
        ];

        return response()->json($stats);
    }

    // Search functionality
    public function search(Request $request)
    {
        $query = $request->input('query');
        $category = $request->input('category');
        $supplier = $request->input('supplier');
        $stock_filter = $request->input('stock_filter');
        
        $inventoryQuery = Inventory::query();
        
        // Text search
        if ($query) {
            $inventoryQuery->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('barcode', 'like', "%{$query}%");
            });
        }
        
        // Category filter
        if ($category) {
            $inventoryQuery->where('category', $category);
        }
        
        // Supplier filter
        if ($supplier) {
            $inventoryQuery->where('supplier', 'like', '%' . $supplier . '%');
        }
        
        // Stock filter
        if ($stock_filter) {
            switch ($stock_filter) {
                case 'in_stock':
                    $inventoryQuery->where('current_stock', '>', 5);
                    break;
                case 'low_stock':
                    $inventoryQuery->where('current_stock', '<=', 5)->where('current_stock', '>', 0);
                    break;
                case 'out_of_stock':
                    $inventoryQuery->where('current_stock', 0);
                    break;
                case 'expiring_soon':
                    $inventoryQuery->where('expiration_date', '<=', now()->addDays(7))
                                  ->where('expiration_date', '>', now());
                    break;
            }
        }
        
        $inventory = $inventoryQuery->orderBy('created_at', 'desc')->paginate(10);
        
        // Store search in session for history
        if ($query) {
            $searchHistory = session('search_history', []);
            if (!in_array($query, $searchHistory)) {
                array_unshift($searchHistory, $query);
                $searchHistory = array_slice($searchHistory, 0, 5); // Keep only last 5 searches
                session(['search_history' => $searchHistory]);
            }
        }

        return view('inventory.index', compact('inventory', 'query', 'category', 'supplier', 'stock_filter'));
    }

    // Cashier-specific methods
    public function stockAlerts()
    {
        $lowStockItems = Inventory::where('current_stock', '<=', 5)
            ->where('current_stock', '>', 0)
            ->orderBy('current_stock', 'asc')
            ->get();

        $outOfStockItems = Inventory::where('current_stock', 0)->get();

        return response()->json([
            'low_stock' => $lowStockItems,
            'out_of_stock' => $outOfStockItems,
            'low_stock_count' => $lowStockItems->count(),
            'out_of_stock_count' => $outOfStockItems->count()
        ]);
    }

    public function productSearch()
    {
        return view('cashier.product-search');
    }

    public function searchProducts(Request $request)
    {
        $query = $request->input('query');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $products = Inventory::where('name', 'like', "%{$query}%")
            ->orWhere('barcode', 'like', "%{$query}%")
            ->where('status', 'active')
            ->select('id', 'name', 'barcode', 'selling_price', 'current_stock')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    // Barcode scanner API methods
    public function searchByBarcodeAPI(Request $request)
    {
        $barcode = $request->input('barcode');
        
        if (empty($barcode)) {
            return response()->json([
                'success' => false,
                'message' => 'Barcode is required'
            ], 400);
        }
        
        $product = Inventory::where('barcode', $barcode)
            ->where('status', 'active')
            ->first();
        
        if ($product) {
            $batches = CapstoneInventory::where('id', $product->id)
                ->orderByRaw('CASE WHEN expiration_date IS NULL THEN 1 ELSE 0 END')
                ->orderBy('expiration_date')
                ->get()
                ->map(function ($batch) {
                    $expirationDisplay = $batch->expiration_date 
                        ? Carbon::parse($batch->expiration_date)->format('m-d-Y')
                        : 'N/A';
                    
                    return [
                        'id' => $batch->id,
                        'batch_number' => $batch->batch_number ?? ('#' . $batch->id),
                        'label' => $batch->batch_number 
                            ? "Batch #{$batch->batch_number}" 
                            : "Batch #{$batch->id}",
                        'expiration_date' => $batch->expiration_date ? Carbon::parse($batch->expiration_date)->toDateString() : null,
                        'expiration_display' => $expirationDisplay,
                        'remaining_quantity' => $batch->remaining_quantity
                            ?? $batch->current_stock
                            ?? $batch->stock
                            ?? $batch->quantity
                            ?? 0,
                        'is_expired' => $batch->expiration_date ? Carbon::parse($batch->expiration_date)->isPast() : false,
                    ];
                });
            
            if ($batches->isEmpty()) {
                $capstoneBatches = CapstoneInventory::where('barcode', $product->barcode)
                    ->orderByRaw('CASE WHEN expiration_date IS NULL THEN 1 ELSE 0 END')
                    ->orderBy('expiration_date')
                    ->get()
                    ->map(function ($capstone) {
                        $expirationDisplay = $capstone->expiration_date
                            ? Carbon::parse($capstone->expiration_date)->format('m-d-Y')
                            : ($capstone->created_at ? $capstone->created_at->format('m-d-Y') : 'N/A');
                        return [
                            'id' => $capstone->id,
                            'batch_number' => $capstone->batch_number ?? $capstone->id,
                            'label' => "Batch #{$capstone->id}",
                            'created_display' => $capstone->created_at ? $capstone->created_at->format('m-d-Y') : null,
                            'expiration_date' => $capstone->expiration_date ? Carbon::parse($capstone->expiration_date)->toDateString() : null,
                            'expiration_display' => $expirationDisplay,
                            'remaining_quantity' => $capstone->current_stock
                                ?? $capstone->stock
                                ?? $capstone->quantity
                                ?? 0,
                            'is_expired' => $capstone->expiration_date ? Carbon::parse($capstone->expiration_date)->isPast() : false,
                        ];
                    });
                
                if ($capstoneBatches->isNotEmpty()) {
                    $batches = $capstoneBatches;
                }
            }
            
            if ($batches->isEmpty()) {
                $legacyBatches = Item::where('inventory_id', $product->id)
                    ->orderBy('expiration_date')
                    ->get()
                    ->map(function ($item) {
                        $expirationDisplay = $item->expiration_date 
                            ? Carbon::parse($item->expiration_date)->format('m-d-Y')
                            : 'N/A';
                        
                        return [
                            'id' => $item->id,
                            'batch_number' => $item->batch_number ?? ('#' . $item->id),
                            'label' => $item->batch_number 
                                ? "Batch #{$item->batch_number}" 
                                : "Batch #{$item->id}",
                            'expiration_date' => $item->expiration_date ? Carbon::parse($item->expiration_date)->toDateString() : null,
                            'expiration_display' => $expirationDisplay,
                            'remaining_quantity' => $item->stocks_left ?? 0,
                            'is_expired' => $item->expiration_date ? Carbon::parse($item->expiration_date)->isPast() : false,
                        ];
                    });
                
                if ($legacyBatches->isNotEmpty()) {
                    $batches = $legacyBatches;
                }
            }
            
            if ($batches->isEmpty()) {
                $fallbackExpiration = $product->expiration_date ? Carbon::parse($product->expiration_date) : null;
                $batches = collect([[
                    'id' => $product->id,
                    'batch_number' => '#'.$product->id,
                    'label' => "Batch #{$product->id}",
                    'expiration_date' => $fallbackExpiration ? $fallbackExpiration->toDateString() : null,
                    'expiration_display' => $fallbackExpiration ? $fallbackExpiration->format('m-d-Y') : 'N/A',
                    'remaining_quantity' => $product->current_stock ?? 0,
                    'is_expired' => $fallbackExpiration ? $fallbackExpiration->isPast() : false,
                ]]);
            }
            
            $batches = $batches->values();
            
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'barcode' => $product->barcode,
                    'selling_price' => $product->selling_price,
                    'current_stock' => $product->current_stock,
                    'category' => $product->category,
                    'expiration_date' => $product->expiration_date,
                    'status' => $product->status,
                    'batches' => $batches,
                ]
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    public function processTransaction(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,card,digital',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0'
        ]);

        return DB::transaction(function () use ($request) {
            // Create sale record using Sale model
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'subtotal' => $request->subtotal,
                'discount' => 0,
                'tax' => $request->tax,
                'total' => $request->total,
                'cash_tendered' => $request->total,
                'change_due' => 0,
                'payment_method' => $request->payment_method,
            ]);

            // Create sale items and update inventory
            foreach ($request->items as $item) {
                $inventory = Inventory::lockForUpdate()->find($item['id']);
                
                if (!$inventory) {
                    throw new \Exception("Product not found: {$item['id']}");
                }

                if ($inventory->current_stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$inventory->name}. Available: {$inventory->current_stock}, Requested: {$item['quantity']}");
                }

                // Create sale item using SaleItem model
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'inventory_id' => $inventory->id,
                    'name' => $inventory->name,
                    'sku' => $inventory->sku,
                    'barcode' => $inventory->barcode,
                    'quantity' => $item['quantity'],
                    'unit_price' => $inventory->selling_price,
                    'line_total' => $inventory->selling_price * $item['quantity'],
                ]);

                // Update inventory stock and log remaining stocks
                $previous = \Illuminate\Support\Facades\Schema::hasColumn('inventory', 'current_stocks')
                    ? (int) $inventory->current_stocks
                    : (int) $inventory->current_stock;
                $inventory->decrement('current_stock', $item['quantity']);
                $left = $inventory->fresh()->current_stock;
                
                // Log stock deduction in items_logs table
                try {
                    // Find the latest item record for this inventory
                    $latestItem = Item::where('inventory_id', $inventory->id)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    
                    if ($latestItem) {
                        ItemLog::create([
                            'item_id' => $latestItem->id,
                            'inventory_id' => $inventory->id,
                            'product_name' => $inventory->name,
                            'category' => $inventory->category,
                            'stocks_left' => $left,
                            'expiration_date' => $inventory->expiration_date,
                            'batch_number' => $latestItem->batch_number,
                            'action' => 'deducted',
                        ]);
                    }
                } catch (\Throwable $e) {
                    // Log error but don't block transaction
                    Log::error('Failed to log stock deduction', [
                        'inventory_id' => $inventory->id,
                        'error' => $e->getMessage()
                    ]);
                }

                // Ensure single row per barcode in stocks table; update cumulative values
                $barcode = $inventory->barcode;
                $qtySold = (int) $item['quantity'];

                $stock = Stock::firstOrNew(['barcode' => $barcode]);
                $stock->inventory_id = $inventory->id;
                $stock->sale_id = $sale->id;
                $stock->name = $inventory->name;
                $stock->previous_stock = $previous;
                $stock->quantity_sold = (int) ($stock->exists ? $stock->quantity_sold : 0) + $qtySold;
                $stock->stocks_left = $left;
                $stock->save();
            }

            return response()->json([
                'success' => true,
                'sale_id' => $sale->id,
                'message' => 'Transaction completed successfully'
            ]);
        });
    }

    // API methods for popup functionality
    public function apiIndex(Request $request)
    {
        $query = $request->input('query');
        $category = $request->input('category');
        $supplier = $request->input('supplier');
        $stock_filter = $request->input('stock_filter');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $minStock = $request->input('min_stock');
        $maxStock = $request->input('max_stock');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $perPage = $request->input('per_page', 10);
        $sortField = $request->input('sort_field', 'id');
        $sortDirection = $request->input('sort_direction', 'desc');
        
        $inventoryQuery = Inventory::query();
        
        // Text search
        if ($query) {
            $inventoryQuery->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('barcode', 'like', "%{$query}%");
                
                // Only search SKU if the column exists
                if (Schema::hasColumn('inventory', 'sku')) {
                    $q->orWhere('sku', 'like', "%{$query}%");
                }
            });
        }
        
        // Category filter
        if ($category) {
            $inventoryQuery->where('category', $category);
        }
        
        // Supplier filter
        if ($supplier) {
            $inventoryQuery->where('supplier', 'like', '%' . $supplier . '%');
        }
        
        // Stock filter
        if ($stock_filter) {
            switch ($stock_filter) {
                case 'in_stock':
                    $inventoryQuery->where('current_stock', '>', 5);
                    break;
                case 'low_stock':
                    $inventoryQuery->where('current_stock', '<=', 5)->where('current_stock', '>', 0);
                    break;
                case 'out_of_stock':
                    $inventoryQuery->where('current_stock', 0);
                    break;
                case 'expiring_soon':
                    $inventoryQuery->where('expiration_date', '<=', now()->addDays(7))
                                  ->where('expiration_date', '>', now());
                    break;
            }
        }

        // Price range filter
        if ($minPrice) {
            $inventoryQuery->where('selling_price', '>=', $minPrice);
        }
        if ($maxPrice) {
            $inventoryQuery->where('selling_price', '<=', $maxPrice);
        }

        // Stock range filter
        if ($minStock) {
            $inventoryQuery->where('current_stock', '>=', $minStock);
        }
        if ($maxStock) {
            $inventoryQuery->where('current_stock', '<=', $maxStock);
        }

        // Date range filter (for created_at or expiration_date)
        if ($startDate) {
            $inventoryQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $inventoryQuery->whereDate('created_at', '<=', $endDate);
        }
        
        $inventory = $inventoryQuery->orderBy($sortField, $sortDirection)->paginate($perPage);
        
        return response()->json($inventory);
    }

    public function apiShow($id)
    {
        $inventory = Inventory::findOrFail($id);
        return response()->json($inventory);
    }

    public function apiStore(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'barcode' => 'required|string', // allow merge when barcode exists
                'category' => 'required|string|max:255',
                'subcategory' => 'nullable|string|max:255',
                'supplier' => 'required|string|max:255',
                'cost_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'current_stock' => 'required|integer|min:0',
                'expiration_date' => 'required|date'
            ]);

            $data = $request->only([
                'name', 'barcode', 'category', 'subcategory', 'supplier', 'cost_price', 
                'selling_price', 'current_stock', 'expiration_date'
            ]);
            
            // Detect existing columns in DB to avoid inserting unknown columns
            $columns = Schema::getColumnListing('inventory');

            // Auto-generate SKU only if the column exists
            if (in_array('sku', $columns)) {
                if (empty($request->input('sku'))) {
                    // Generate unique SKU with barcode and timestamp
                    $data['sku'] = $data['barcode'] . '-' . microtime(true);
                } else {
                    $data['sku'] = $request->input('sku');
                }
                // Ensure SKU is unique (in case of race condition)
                while (Inventory::where('sku', $data['sku'])->exists()) {
                    $data['sku'] = $data['barcode'] . '-' . microtime(true) . '-' . mt_rand(1000, 9999);
                }
            }
            
            // Set default minimum_stock only if column exists
            if (in_array('minimum_stock', $columns)) {
                $data['minimum_stock'] = $request->input('minimum_stock', 10);
            }
            
            // Set default status for internal use
            if (in_array('status', $columns) && !isset($data['status'])) {
                $data['status'] = 'active';
            }

            // Filter only existing columns to be saved
            $data = array_intersect_key($data, array_flip($columns));

            $inventory = Inventory::create($data);

            // Persist simplified record in items table for quick tracking
            // New products get ascending batch numbers starting from 1 (based on capstone item_logs)
            try {
                // Get the next batch number for this specific product (name + barcode) from item_logs table
                // Batch numbers start from 1 and increment for each product with the same name and barcode
                $nextBatchNumber = 1;
                try {
                    // Get the max batch number for products with the same name and barcode
                    $maxBatchNumber = CapstoneItemLog::where('product_name', $inventory->name)
                        ->where('barcode', $inventory->barcode)
                        ->whereNotNull('batch_number')
                        ->where('batch_number', '!=', '')
                        ->pluck('batch_number')
                        ->map(function($bn) {
                            // Convert to integer if numeric, return 0 otherwise
                            return is_numeric($bn) ? (int)$bn : 0;
                        })
                        ->filter(function($bn) {
                            return $bn > 0;
                        });
                    
                    if ($maxBatchNumber->isNotEmpty()) {
                        $nextBatchNumber = $maxBatchNumber->max() + 1;
                    }
                } catch (\Throwable $e) {
                    // If capstone table doesn't exist or has issues, start from 1
                    Log::warning('Could not get max batch number from capstone item_logs via API', [
                        'error' => $e->getMessage()
                    ]);
                    $nextBatchNumber = 1;
                }
                
                $item = Item::create([
                    'inventory_id' => $inventory->id,
                    'product_name' => $inventory->name,
                    'category' => $inventory->category,
                    'stocks_left' => (int) $inventory->current_stock,
                    'expiration_date' => $inventory->expiration_date,
                    'batch_number' => (string) $nextBatchNumber, // Ascending batch number for new products
                ]);
                
                // Log action in items_logs table
                ItemLog::create([
                    'item_id' => $item->id,
                    'inventory_id' => $inventory->id,
                    'product_name' => $inventory->name,
                    'category' => $inventory->category,
                    'stocks_left' => (int) $inventory->current_stock,
                    'expiration_date' => $inventory->expiration_date,
                    'batch_number' => (string) $nextBatchNumber,
                    'action' => 'added',
                ]);

                $this->logCapstoneItemLog($inventory, $nextBatchNumber, (int) $inventory->current_stock);
                
                // Log success for debugging
                Log::info('Item logged successfully via API', [
                    'item_id' => $item->id,
                    'inventory_id' => $inventory->id,
                    'product_name' => $inventory->name,
                    'batch_number' => $nextBatchNumber
                ]);
            } catch (\Throwable $e) {
                // Log error but don't block API response
                Log::error('Failed to log item in items table via API', [
                    'inventory_id' => $inventory->id,
                    'product_name' => $inventory->name,
                    'error' => $e->getMessage()
                ]);
            }

            $this->createCapstoneInventoryEntry($inventory, $nextBatchNumber);

            // Also add an initial stocks row capturing name, barcode, and current stock
            try {
                $current = Schema::hasColumn('inventory', 'current_stocks')
                    ? (int) ($inventory->current_stocks ?? $inventory->current_stock)
                    : (int) $inventory->current_stock;

                Stock::create([
                    'inventory_id' => $inventory->id,
                    'name' => $inventory->name,
                    'barcode' => $inventory->barcode,
                    'previous_stock' => $current,
                    'quantity_sold' => 0,
                    'stocks_left' => $current,
                ]);
            } catch (\Throwable $e) {
                // No-op: avoid blocking creation if optional log fails
            }

            return response()->json([
                'success' => true,
                'message' => 'Item created successfully',
                'item' => $inventory
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function apiUpdate(Request $request, $id)
    {
        try {
            $inventory = Inventory::findOrFail($id);
            $request->validate([
                'name' => 'required|string|max:255',
                'barcode' => 'required|string|unique:inventory,barcode,' . $inventory->id,
                'category' => 'required|string|max:255',
                'subcategory' => 'nullable|string|max:255',
                'supplier' => 'required|string|max:255',
                'cost_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'current_stock' => 'required|integer|min:0',
                'expiration_date' => 'nullable|date'
            ]);

            $data = $request->only([
                'name', 'barcode', 'category', 'subcategory', 'supplier', 'cost_price', 
                'selling_price', 'current_stock', 'expiration_date'
            ]);
            
            // Preserve existing SKU if not being updated and column exists
            $columns = Schema::getColumnListing('inventory');
            if (in_array('sku', $columns) && !empty($request->input('sku'))) {
                $data['sku'] = $request->input('sku');
            }

            // Filter only existing columns to be saved
            $data = array_intersect_key($data, array_flip($columns));

            $inventory->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Item updated successfully',
                'item' => $inventory->fresh()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function apiDestroy($id)
    {
        $inventory = Inventory::findOrFail($id);
        $inventory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item deleted successfully'
        ]);
    }

    public function cashTransaction(Request $request)
    {
        $request->validate([
            'type' => 'required|in:cash_in,cash_out',
            'amount' => 'required|numeric|min:0.01',
            'source' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500'
        ]);

        DB::table('cash_movements')->insert([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'amount' => $request->amount,
            'reason' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cash transaction recorded successfully'
        ]);
    }

    /**
     * Fetch the column listing for capstone.inventory once per request.
     */
    protected function getCapstoneInventoryColumns(): array
    {
        static $columns = null;

        if ($columns !== null) {
            return $columns;
        }

        try {
            $columns = Schema::connection('capstone')->getColumnListing('inventory');
        } catch (\Throwable $e) {
            Log::warning('Unable to read capstone inventory columns', [
                'error' => $e->getMessage(),
            ]);
            $columns = [];
        }

        return $columns;
    }

    /**
     * Mirror a newly added inventory item into the capstone.inventory table.
     */
    protected function createCapstoneInventoryEntry(Inventory $inventory, int $batchNumber, ?int $quantity = null): void
    {
        $quantity = $quantity ?? (int) $inventory->current_stock;

        try {
            $columns = $this->getCapstoneInventoryColumns();
            if (empty($columns)) {
                return;
            }

            $payload = [
                'inventory_id' => $inventory->id,
                'product_name' => $inventory->name,
                'name' => $inventory->name,
                'barcode' => $inventory->barcode,
                'batch_number' => $batchNumber,
                'stock' => $quantity,
                'current_stock' => $quantity,
                'quantity' => $quantity,
                'remaining_quantity' => $quantity,
                'selling_price' => $inventory->selling_price,
                'cost_price' => $inventory->cost_price,
                'expiration_date' => $inventory->expiration_date,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $payload = array_intersect_key($payload, array_flip($columns));

            if (!empty($payload)) {
                CapstoneInventory::create($payload);
            }
        } catch (\Throwable $e) {
            Log::warning('Capstone inventory sync failed', [
                'inventory_id' => $inventory->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Keep the capstone.inventory quantity in sync when stock is merged or adjusted.
     */
    protected function incrementCapstoneInventoryStock(Inventory $inventory, int $quantity): void
    {
        try {
            $record = CapstoneInventory::where('barcode', $inventory->barcode)
                ->orderByDesc('id')
                ->first();

            if (!$record) {
                // No mirror yet, create one so counts stay accurate.
                $this->createCapstoneInventoryEntry($inventory, $this->resolveBatchNumber($inventory), $quantity);
                return;
            }

            $columns = $this->getCapstoneInventoryColumns();
            $updates = [];

            foreach (['current_stock', 'stock', 'quantity', 'remaining_quantity'] as $column) {
                if (in_array($column, $columns)) {
                    $updates[$column] = (int) ($record->{$column} ?? 0) + $quantity;
                }
            }

            if (!empty($updates)) {
                $record->fill($updates);
                $record->save();
            }
        } catch (\Throwable $e) {
            Log::warning('Failed updating capstone inventory stock', [
                'inventory_id' => $inventory->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Write to capstone.item_logs table with the most recent stock state.
     */
    protected function logCapstoneItemLog(Inventory $inventory, ?int $batchNumber, int $quantity): void
    {
        try {
            $batch = $batchNumber ?? $this->resolveBatchNumber($inventory);

            CapstoneItemLog::create([
                'batch_number' => (string) $batch,
                'product_name' => $inventory->name,
                'barcode' => $inventory->barcode,
                'stocks_left' => (int) $inventory->current_stock,
                'stocks' => $quantity,
                'date' => Carbon::now()->toDateString(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Failed syncing capstone item logs', [
                'inventory_id' => $inventory->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Determine a reasonable batch number for legacy data when not explicitly provided.
     */
    protected function resolveBatchNumber(Inventory $inventory): int
    {
        $batch = Item::where('inventory_id', $inventory->id)
            ->orderByDesc('created_at')
            ->value('batch_number');

        if ($batch) {
            return (int) $batch;
        }

        $capstoneBatch = CapstoneInventory::where('barcode', $inventory->barcode)
            ->orderByDesc('id')
            ->value('batch_number');

        if ($capstoneBatch) {
            return (int) $capstoneBatch;
        }

        return (int) $inventory->id;
    }
}
