<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\ReorderRequest;
use App\Models\SaleItem;
use App\Services\ForecastingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportsController extends Controller
{
    protected $forecastingService;
    
    public function __construct(ForecastingService $forecastingService)
    {
        $this->forecastingService = $forecastingService;
    }
    
    /**
     * Get items expiring within the next 3 days
     */
    public function expiringItems(Request $request)
    {
        try {
            // Get items that will expire within the next 3 days
            $today = Carbon::today();
            $expiryCutoff = $today->copy()->addDays(3);
            
            $items = Inventory::whereNotNull('expiration_date')
                ->whereDate('expiration_date', '<=', $expiryCutoff)
                ->whereDate('expiration_date', '>=', $today)
                ->where('status', 'active')
                ->orderBy('expiration_date', 'asc')
                ->get()
                ->map(function($item) use ($today) {
                    // Handle expiration_date which is cast as date in the model
                    $expirationDate = $item->expiration_date instanceof Carbon 
                        ? $item->expiration_date->copy()->startOfDay()
                        : Carbon::parse($item->expiration_date)->startOfDay();
                    
                    $daysUntilExpiry = $today->diffInDays($expirationDate, false);
                    
                    // Only include items that haven't expired yet
                    if ($daysUntilExpiry < 0) {
                        return null;
                    }
                    
                    // Format expiration_date for JSON response
                    $expirationDateFormatted = $expirationDate->format('Y-m-d');
                    
                    return [
                        'id' => $item->id,
                        'name' => $item->name,
                        'barcode' => $item->barcode,
                        'category' => $item->category,
                        'current_stock' => $item->current_stock,
                        'expiration_date' => $expirationDateFormatted,
                        'days_until_expiry' => max(0, $daysUntilExpiry),
                        'status' => $item->status
                    ];
                })
                ->filter(function($item) {
                    return $item !== null;
                })
                ->values();
            
            return response()->json([
                'success' => true,
                'data' => $items,
                'count' => $items->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load expiring items: ' . $e->getMessage(),
                'data' => [],
                'count' => 0
            ], 500);
        }
    }

    /**
     * Reorder recommendations: What to order, when, and how much
     */
    public function reorderRecommendations(Request $request)
    {
        $lookbackDays = max(7, (int) $request->input('lookback_days', 30));
        $leadTimeDays = max(0, (int) $request->input('lead_time_days', 3));
        $reviewPeriodDays = max(0, (int) $request->input('review_period_days', 7));
        $forecastDays = max(7, min(90, (int) $request->input('forecast_days', 30)));

        $since = Carbon::now()->subDays($lookbackDays);
        $pendingByInventory = ReorderRequest::whereIn('status', ['pending', 'ordered'])
            ->get()
            ->groupBy('inventory_id');

        // Get sales per inventory within lookback (for fallback calculation)
        $salesAgg = SaleItem::where('created_at', '>=', $since)
            ->selectRaw('inventory_id, SUM(quantity) as total_qty')
            ->groupBy('inventory_id')
            ->pluck('total_qty', 'inventory_id');

        $daysWindow = max(1, $lookbackDays);

        $items = Inventory::active()->get()->map(function ($item) use (
            $salesAgg,
            $daysWindow,
            $leadTimeDays,
            $reviewPeriodDays,
            $pendingByInventory,
            $forecastDays
        ) {
            // Try ARIMA forecasting first
            $arimaForecast = null;
            $forecastMethod = 'simple_average';
            $avgDailyDemand = 0;
            $reorderPoint = 0;
            $orderQty = 0;
            $shouldOrder = false;
            $forecastConfidence = 0;
            
            try {
                $forecastResult = $this->forecastingService->forecast(
                    $item->id,
                    $forecastDays,
                    (int) $item->current_stock,
                    (int) ($item->minimum_stock ?? 0)
                );
                
                if ($forecastResult['success'] && isset($forecastResult['reorder_recommendations'])) {
                    $arimaForecast = $forecastResult;
                    $forecastMethod = 'arima';
                    $reorderRec = $forecastResult['reorder_recommendations'];
                    
                    // Use ARIMA-based recommendations
                    $avgDailyDemand = $reorderRec['forecasted_daily_demand'] ?? 0;
                    $reorderPoint = $reorderRec['reorder_point'] ?? 0;
                    $orderQty = $reorderRec['recommended_order_quantity'] ?? 0;
                    $shouldOrder = $reorderRec['should_reorder'] ?? false;
                    $forecastConfidence = $forecastResult['confidence'] ?? 0;
                } else {
                    // Fallback to simple average
                    throw new \Exception('ARIMA forecast not available');
                }
            } catch (\Exception $e) {
                // Fallback to simple average calculation
                $totalSold = (float) ($salesAgg[$item->id] ?? 0);
                $avgDailyDemand = $totalSold / $daysWindow;
                
                // Safety stock: prefer configured minimum_stock; fallback to 25% of lead-time demand
                $safetyStock = (int) ($item->minimum_stock ?? 0);
                if ($safetyStock <= 0) {
                    $safetyStock = (int) ceil($avgDailyDemand * max(1, $leadTimeDays) * 0.25);
                }
                
                // Reorder Point (ROP) = demand during lead time + safety stock
                $reorderPoint = ($avgDailyDemand * $leadTimeDays) + $safetyStock;
                
                // Target level: use maximum_stock if present; else cover lead time + review period + safety
                $targetLevel = $item->maximum_stock && $item->maximum_stock > 0
                    ? (int) $item->maximum_stock
                    : (int) ceil(($avgDailyDemand * ($leadTimeDays + $reviewPeriodDays)) + $safetyStock);
                
                $shouldOrder = $item->current_stock <= $reorderPoint || ($item->minimum_stock && $item->current_stock < $item->minimum_stock);
                $orderQty = $shouldOrder ? max(0, $targetLevel - (int) $item->current_stock) : 0;
                $forecastConfidence = 0;
            }

            $pending = optional($pendingByInventory->get($item->id))->first();

            return [
                'id' => $item->id,
                'name' => $item->name,
                'barcode' => $item->barcode,
                'category' => $item->category,
                'current_stock' => (int) $item->current_stock,
                'minimum_stock' => (int) ($item->minimum_stock ?? 0),
                'maximum_stock' => (int) ($item->maximum_stock ?? 0),
                'avg_daily_demand' => round($avgDailyDemand, 4),
                'reorder_point' => (float) $reorderPoint,
                'should_order' => (bool) $shouldOrder,
                'order_quantity' => (int) $orderQty,
                'forecast_method' => $forecastMethod,
                'forecast_confidence' => round($forecastConfidence ?? 0, 2),
                'arima_forecast' => $arimaForecast ? [
                    'forecasted_demand' => $arimaForecast['reorder_recommendations']['forecasted_demand'] ?? null,
                    'forecast_period' => $forecastDays,
                ] : null,
                'pending_order' => $pending ? [
                    'id' => $pending->id,
                    'status' => $pending->status,
                    'requested_quantity' => (int) $pending->requested_quantity,
                    'requested_at' => optional($pending->ordered_at ?? $pending->created_at)->toDateTimeString(),
                ] : null,
            ];
        })->filter(function ($row) {
            return $row['should_order'] && $row['order_quantity'] > 0;
        })->values();

        return response()->json([
            'success' => true,
            'data' => $items,
            'count' => $items->count(),
        ]);
    }

    /**
     * Create or update a reorder request for a recommended item.
     */
    public function placeReorder(Request $request)
    {
        $validated = $request->validate([
            'inventory_id' => 'required|exists:inventory,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $inventory = Inventory::findOrFail($validated['inventory_id']);
        $quantity = (int) $validated['quantity'];

        $existing = ReorderRequest::where('inventory_id', $inventory->id)
            ->whereIn('status', ['pending', 'ordered'])
            ->first();

        if ($existing) {
            $existing->requested_quantity += $quantity;
            $existing->status = 'ordered';
            $existing->ordered_at = now();
            $existing->requested_by = auth()->id();
            $existing->name = $inventory->name;
            $existing->barcode = $inventory->barcode;
            if (!empty($validated['notes'])) {
                $existing->notes = $validated['notes'];
            }
            $existing->save();

            return response()->json([
                'success' => true,
                'message' => "Updated reorder request for {$inventory->name}.",
                'data' => $existing->fresh(),
                'updated_existing' => true,
            ]);
        }

        $reorder = ReorderRequest::create([
            'inventory_id' => $inventory->id,
            'name' => $inventory->name,
            'barcode' => $inventory->barcode,
            'requested_quantity' => $quantity,
            'status' => 'ordered',
            'requested_by' => auth()->id(),
            'ordered_at' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Placed reorder for {$inventory->name}.",
            'data' => $reorder,
            'updated_existing' => false,
        ], 201);
    }

    /**
     * Generate ARIMA forecast for a specific inventory item
     */
    public function arimaForecast(Request $request, $inventoryId)
    {
        try {
            $inventory = Inventory::findOrFail($inventoryId);
            
            $forecastDays = (int) $request->input('forecast_days', 30);
            $forecastDays = max(7, min(90, $forecastDays)); // Limit between 7-90 days
            
            // Get forecasting result
            $result = $this->forecastingService->forecast(
                $inventoryId,
                $forecastDays,
                $inventory->current_stock,
                $inventory->minimum_stock ?? 0
            );
            
            // Add inventory details to result
            $result['inventory'] = [
                'id' => $inventory->id,
                'name' => $inventory->name,
                'barcode' => $inventory->barcode,
                'category' => $inventory->category,
                'current_stock' => $inventory->current_stock,
                'minimum_stock' => $inventory->minimum_stock,
            ];
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate forecast: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate ARIMA forecasts for all inventory items
     */
    public function batchArimaForecast(Request $request)
    {
        try {
            $forecastDays = (int) $request->input('forecast_days', 30);
            $forecastDays = max(7, min(90, $forecastDays));
            
            // Get all active inventory items
            $inventoryItems = Inventory::active()->get();
            
            $results = [];
            foreach ($inventoryItems as $item) {
                $forecastResult = $this->forecastingService->forecast(
                    $item->id,
                    $forecastDays,
                    $item->current_stock,
                    $item->minimum_stock ?? 0
                );
                
                // Only include successful forecasts with reorder recommendations
                if ($forecastResult['success'] && isset($forecastResult['reorder_recommendations'])) {
                    $reorder = $forecastResult['reorder_recommendations'];
                    if ($reorder['should_reorder']) {
                        $results[] = [
                            'inventory_id' => $item->id,
                            'name' => $item->name,
                            'barcode' => $item->barcode,
                            'category' => $item->category,
                            'current_stock' => $item->current_stock,
                            'forecast' => $forecastResult,
                            'reorder_recommendations' => $reorder
                        ];
                    }
                }
            }
            
            // Sort by urgency
            usort($results, function($a, $b) {
                $urgencyOrder = ['high' => 3, 'medium' => 2, 'low' => 1];
                $urgencyA = $urgencyOrder[$a['reorder_recommendations']['urgency']] ?? 0;
                $urgencyB = $urgencyOrder[$b['reorder_recommendations']['urgency']] ?? 0;
                return $urgencyB - $urgencyA;
            });
            
            return response()->json([
                'success' => true,
                'forecast_days' => $forecastDays,
                'total_items_checked' => $inventoryItems->count(),
                'items_needing_reorder' => count($results),
                'data' => $results
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate batch forecasts: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get forecast summary statistics
     */
    public function forecastSummary(Request $request)
    {
        try {
            $lookbackDays = (int) $request->input('lookback_days', 90);
            
            $summary = $this->forecastingService->getForecastSummary($lookbackDays);
            
            return response()->json([
                'success' => true,
                'lookback_days' => $lookbackDays,
                'summary' => $summary
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to get forecast summary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate comprehensive forecasting report
     */
    public function forecastingReport(Request $request)
    {
        try {
            $forecastDays = (int) $request->input('forecast_days', 30);
            $forecastDays = max(7, min(90, $forecastDays));
            
            // Get items needing immediate attention
            $lowStockItems = Inventory::active()
                ->whereColumn('current_stock', '<=', 'minimum_stock')
                ->orWhere('current_stock', '<=', 5)
                ->get();
            
            // Get forecast summary
            $summary = $this->forecastingService->getForecastSummary();
            
            // Get ARIMA forecasts for low stock items
            $lowStockForecasts = [];
            foreach ($lowStockItems as $item) {
                $forecast = $this->forecastingService->forecast(
                    $item->id,
                    $forecastDays,
                    $item->current_stock,
                    $item->minimum_stock ?? 0
                );
                
                if ($forecast['success']) {
                    $lowStockForecasts[] = [
                        'inventory' => [
                            'id' => $item->id,
                            'name' => $item->name,
                            'barcode' => $item->barcode,
                            'category' => $item->category,
                            'current_stock' => $item->current_stock,
                            'minimum_stock' => $item->minimum_stock
                        ],
                        'forecast' => $forecast
                    ];
                }
            }
            
            return response()->json([
                'success' => true,
                'forecast_days' => $forecastDays,
                'generated_at' => Carbon::now()->toISOString(),
                'summary' => $summary,
                'low_stock_items_count' => $lowStockItems->count(),
                'low_stock_forecasts' => $lowStockForecasts
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate forecasting report: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get daily sales report
     */
    public function dailySales(Request $request)
    {
        try {
            // Support both single date and date range
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $date = $request->input('date', Carbon::now()->toDateString());
            $sort = $request->input('sort', 'date_desc');
            
            $query = DB::table('sales');
            
            // Apply date filtering
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ]);
            } else {
                $query->whereDate('created_at', $date);
            }
            
            // Apply sorting
            $sortField = 'created_at';
            $sortDirection = 'asc';
            
            switch($sort) {
                case 'date_asc':
                    $sortField = 'created_at';
                    $sortDirection = 'asc';
                    break;
                case 'date_desc':
                    $sortField = 'created_at';
                    $sortDirection = 'desc';
                    break;
                case 'sales_asc':
                    $sortField = 'total';
                    $sortDirection = 'asc';
                    break;
                case 'sales_desc':
                    $sortField = 'total';
                    $sortDirection = 'desc';
                    break;
                case 'transactions_asc':
                    // Will sort by ID for transaction count
                    $sortField = 'id';
                    $sortDirection = 'asc';
                    break;
                case 'transactions_desc':
                    $sortField = 'id';
                    $sortDirection = 'desc';
                    break;
            }
            
            // Get all transactions for the date range
            $transactions = $query
                ->orderBy($sortField, $sortDirection)
                ->get()
                ->map(function($sale) {
                    $items = DB::table('sale_items')
                        ->where('sale_id', $sale->id)
                        ->get();
                    
                    return [
                        'id' => $sale->id,
                        'sale_id' => $sale->id,
                        'created_at' => $sale->created_at,
                        'date' => $sale->created_at,
                        'subtotal' => (float) $sale->subtotal,
                        'discount' => (float) ($sale->discount ?? 0),
                        'tax' => (float) ($sale->tax ?? 0),
                        'total' => (float) $sale->total,
                        'payment_method' => $sale->payment_method ?? 'cash',
                        'items_count' => $items->count(),
                        'items' => $items
                    ];
                });
            
            // Get summary
            $summaryQuery = DB::table('sales');
            
            if ($startDate && $endDate) {
                $summaryQuery->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ]);
            } else {
                $summaryQuery->whereDate('created_at', $date);
            }
            
            $summary = $summaryQuery
                ->selectRaw('
                    COUNT(*) as transactions,
                    SUM(total) as total_sales,
                    SUM(subtotal) as total_subtotal,
                    SUM(discount) as total_discount,
                    SUM(tax) as total_tax
                ')
                ->first();
            
            return response()->json([
                'success' => true,
                'date' => $date,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'sort' => $sort,
                'data' => [
                    'transactions' => $transactions
                ],
                'transactions' => $transactions,
                'summary' => [
                    'transactions' => (int) ($summary->transactions ?? 0),
                    'total_sales' => (float) ($summary->total_sales ?? 0),
                    'total_subtotal' => (float) ($summary->total_subtotal ?? 0),
                    'total_discount' => (float) ($summary->total_discount ?? 0),
                    'total_tax' => (float) ($summary->total_tax ?? 0)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate daily sales report: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get monthly sales report
     */
    public function monthlySales(Request $request)
    {
        try {
            // Support both month and date range
            $month = $request->input('month');
            $startDateInput = $request->input('start_date');
            $endDateInput = $request->input('end_date');
            $sort = $request->input('sort', 'date_desc');
            
            // Determine date range
            if ($startDateInput && $endDateInput) {
                $startDate = Carbon::parse($startDateInput)->startOfDay();
                $endDate = Carbon::parse($endDateInput)->endOfDay();
            } else if ($month) {
                $startDate = Carbon::parse($month . '-01')->startOfMonth();
                $endDate = $startDate->copy()->endOfMonth();
            } else {
                // Default to current month
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
            }
            
            // Get daily breakdown
            $dailyData = [];
            $currentDate = $startDate->copy();
            
            while ($currentDate->lte($endDate)) {
                $dateStr = $currentDate->toDateString();
                
                $daySummary = DB::table('sales')
                    ->whereDate('created_at', $dateStr)
                    ->selectRaw('
                        COUNT(*) as transactions,
                        SUM(total) as total_sales,
                        SUM(CASE WHEN payment_method = "cash" THEN total ELSE 0 END) as cash,
                        SUM(CASE WHEN payment_method = "card" OR payment_method = "credit" OR payment_method = "debit" THEN total ELSE 0 END) as card,
                        SUM(CASE WHEN payment_method NOT IN ("cash", "card", "credit", "debit") OR payment_method IS NULL THEN total ELSE 0 END) as other
                    ')
                    ->first();
                
                $dailyData[] = [
                    'date' => $dateStr,
                    'transactions' => (int) ($daySummary->transactions ?? 0),
                    'total_sales' => (float) ($daySummary->total_sales ?? 0),
                    'cash' => (float) ($daySummary->cash ?? 0),
                    'card' => (float) ($daySummary->card ?? 0),
                    'other' => (float) ($daySummary->other ?? 0)
                ];
                
                $currentDate->addDay();
            }
            
            // Apply sorting to daily data
            usort($dailyData, function($a, $b) use ($sort) {
                switch($sort) {
                    case 'date_asc':
                        return strcmp($a['date'], $b['date']);
                    case 'date_desc':
                        return strcmp($b['date'], $a['date']);
                    case 'sales_asc':
                        return $a['total_sales'] <=> $b['total_sales'];
                    case 'sales_desc':
                        return $b['total_sales'] <=> $a['total_sales'];
                    case 'transactions_asc':
                        return $a['transactions'] <=> $b['transactions'];
                    case 'transactions_desc':
                        return $b['transactions'] <=> $a['transactions'];
                    default:
                        return strcmp($b['date'], $a['date']);
                }
            });
            
            // Get monthly summary
            $monthlySummary = DB::table('sales')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('
                    COUNT(*) as total_transactions,
                    SUM(total) as total_sales,
                    SUM(CASE WHEN payment_method = "cash" THEN total ELSE 0 END) as total_cash,
                    SUM(CASE WHEN payment_method = "card" OR payment_method = "credit" OR payment_method = "debit" THEN total ELSE 0 END) as total_card,
                    SUM(CASE WHEN payment_method NOT IN ("cash", "card", "credit", "debit") OR payment_method IS NULL THEN total ELSE 0 END) as total_other
                ')
                ->first();
            
            return response()->json([
                'success' => true,
                'month' => $month,
                'start_date' => $startDateInput,
                'end_date' => $endDateInput,
                'sort' => $sort,
                'daily_data' => $dailyData,
                'summary' => [
                    'total_transactions' => (int) ($monthlySummary->total_transactions ?? 0),
                    'total_sales' => (float) ($monthlySummary->total_sales ?? 0),
                    'total_cash' => (float) ($monthlySummary->total_cash ?? 0),
                    'total_card' => (float) ($monthlySummary->total_card ?? 0),
                    'total_other' => (float) ($monthlySummary->total_other ?? 0)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate monthly sales report: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get stock management report
     */
    public function stockManagement(Request $request)
    {
        try {
            $items = Inventory::where('status', 'active')
                ->orderBy('current_stock', 'asc')
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->id,
                        'name' => $item->name,
                        'barcode' => $item->barcode,
                        'category' => $item->category,
                        'current_stock' => (int) $item->current_stock,
                        'minimum_stock' => (int) ($item->minimum_stock ?? 0),
                        'maximum_stock' => $item->maximum_stock ? (int) $item->maximum_stock : null,
                        'status' => $item->status
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $items,
                'count' => $items->count()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate stock management report: ' . $e->getMessage()
            ], 500);
        }
    }
}


