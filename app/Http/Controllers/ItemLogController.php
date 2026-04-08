<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\ItemLog;
use App\Models\CapstoneItemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ItemLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        
        // Use default database items_logs table for reliability
        $itemsQuery = ItemLog::query();

            if ($search) {
                $itemsQuery->where(function($q) use ($search) {
                    $q->where('product_name', 'like', '%' . $search . '%')
                      ->orWhere('batch_number', 'like', '%' . $search . '%');
                    
                    // Also search in inventory table by barcode
                    $inventoryIds = Inventory::where('barcode', 'like', '%' . $search . '%')
                        ->pluck('id');
                    if ($inventoryIds->isNotEmpty()) {
                        $q->orWhereIn('inventory_id', $inventoryIds);
                    }
                });
            }

        if ($category) {
            $itemsQuery->where('category', $category);
        }

        $items = $itemsQuery
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $itemsCollection = $items->getCollection();

        // Map items to add category and other fields from inventory
        $sortedItems = $itemsCollection->map(function ($itemLog) {
            try {
                // Get inventory info if available - use inventory_id first, then fallback to name
                $inventory = null;
                if ($itemLog->inventory_id) {
                    try {
                        $inventory = Inventory::find($itemLog->inventory_id);
                    } catch (\Exception $e) {
                        // If find fails, try by name
                    }
                }
                if (!$inventory && $itemLog->product_name) {
                    $inventory = Inventory::where('name', $itemLog->product_name)->first();
                }
                
                $itemLog->resolved_category = $itemLog->category ?? ($inventory ? $inventory->category : 'Uncategorized');
                
                if (!$itemLog->expiration_date && $inventory && $inventory->expiration_date) {
                    try {
                        $itemLog->expiration_date = \Carbon\Carbon::parse($inventory->expiration_date);
                    } catch (\Exception $e) {
                        $itemLog->expiration_date = null;
                    }
                }
                
                // Make it compatible with the view expectations
                $itemLog->product_name = $itemLog->product_name;
                $itemLog->stocks_left = (int) $itemLog->stocks_left;
                $itemLog->barcode = $inventory ? $inventory->barcode : null;
                
                return $itemLog;
            } catch (\Exception $e) {
                Log::error('Error mapping item log in index: ' . $e->getMessage());
                return $itemLog;
            }
        })->sortBy(function ($item) {
            return strtolower($item->resolved_category ?? 'zzzzzz');
        });

        $items->setCollection($sortedItems->values());

        $categories = Inventory::whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('tabs.items-logs', [
            'items' => $items,
            'search' => $search,
            'categoryFilter' => $category,
            'categories' => $categories,
            'totalItemLogs' => ItemLog::count(),
        ]);
    }

    public function apiIndex(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $perPage = $request->input('per_page', 15);
        $page = $request->input('page', 1);

        try {
            // Use default database items_logs table for reliability
            $itemsQuery = ItemLog::query();

            if ($search) {
                $itemsQuery->where(function($q) use ($search) {
                    $q->where('product_name', 'like', '%' . $search . '%')
                      ->orWhere('batch_number', 'like', '%' . $search . '%');
                    
                    // Also search in inventory table by barcode
                    $inventoryIds = Inventory::where('barcode', 'like', '%' . $search . '%')
                        ->pluck('id');
                    if ($inventoryIds->isNotEmpty()) {
                        $q->orWhereIn('inventory_id', $inventoryIds);
                    }
                });
            }

            if ($category) {
                $itemsQuery->where('category', $category);
            }

            $items = $itemsQuery
                ->orderByDesc('created_at')
                ->paginate($perPage, ['*'], 'page', $page);

            $itemsCollection = $items->getCollection();

            // Get categories from inventory to populate dropdown
            $categories = Inventory::whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category');

            // Map items and get category from item_log or inventory
            $data = $itemsCollection->map(function ($itemLog) {
                try {
                    // Get inventory info if available - use inventory_id first, then fallback to name
                    $inventory = null;
                    if ($itemLog->inventory_id) {
                        try {
                            $inventory = Inventory::find($itemLog->inventory_id);
                        } catch (\Exception $e) {
                            // If find fails, try by name
                        }
                    }
                    if (!$inventory && $itemLog->product_name) {
                        $inventory = Inventory::where('name', $itemLog->product_name)->first();
                    }
                    
                    $category = $itemLog->category ?? ($inventory ? $inventory->category : 'Uncategorized');
                    
                    // Get expiration_date from item_log or inventory
                    $expirationDate = 'N/A';
                    if ($itemLog->expiration_date) {
                        try {
                            $expirationDate = \Carbon\Carbon::parse($itemLog->expiration_date)->format('M d, Y');
                        } catch (\Exception $e) {
                            $expirationDate = 'N/A';
                        }
                    } elseif ($inventory && $inventory->expiration_date) {
                        try {
                            $expirationDate = \Carbon\Carbon::parse($inventory->expiration_date)->format('M d, Y');
                        } catch (\Exception $e) {
                            $expirationDate = 'N/A';
                        }
                    }

                    return [
                        'id' => $itemLog->id ?? null,
                        'product_name' => $itemLog->product_name ?? 'N/A',
                        'category' => $category,
                        'stocks_left' => (int)($itemLog->stocks_left ?? 0),
                        'expiration_date' => $expirationDate,
                        'batch_number' => $itemLog->batch_number ?? 'N/A',
                        'barcode' => $inventory ? $inventory->barcode : 'N/A',
                        'created_at' => $itemLog->created_at ? $itemLog->created_at->format('M d, Y h:i A') : 'N/A',
                    ];
                } catch (\Exception $e) {
                    Log::error('Error mapping item log: ' . $e->getMessage(), [
                        'item_log_id' => $itemLog->id ?? null,
                        'error' => $e->getTraceAsString()
                    ]);
                    return null;
                }
            })->filter()->values();

            return response()->json([
                'data' => $data,
                'current_page' => $items->currentPage(),
                'from' => $items->firstItem(),
                'to' => $items->lastItem(),
                'total' => $items->total(),
                'per_page' => $items->perPage(),
                'last_page' => $items->lastPage(),
                'categories' => $categories,
            ]);
        } catch (\Exception $e) {
            Log::error('Error in ItemLogController@apiIndex: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to load items logs: ' . $e->getMessage(),
                'data' => [],
                'total' => 0,
                'categories' => [],
            ], 500);
        }
    }
}


