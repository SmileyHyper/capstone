<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Symfony\Component\Process\Process;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->only(['showLogin', 'login']);
        $this->middleware('auth')->only(['dashboard', 'logout']);
    }

    public function showLogin()
    {
        return view('welcome');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/welcome');
    }

    public function dashboard()
    {
        // Check user role and redirect accordingly
        if (Auth::user()->isCashier()) {
            // Force time-in popup on first load after login
            return redirect()->route('cashier.scan', ['force_timein' => 1]);
        }
        
        return $this->adminDashboard();
    }

    private function adminDashboard()
    {
        $today = Carbon::today();
        $inThirtyDays = Carbon::today()->addDays(30);

        // Get inventory statistics
        $totalItems = DB::table('inventory')->count();
        $totalValue = DB::table('inventory')->sum(DB::raw('current_stock * cost_price'));
        $lowStockCount = DB::table('inventory')->where('current_stock', '<=', 5)->count();
        $expiringSoonCount = DB::table('inventory')
            ->whereNotNull('expiration_date')
            ->whereBetween('expiration_date', [$today->toDateString(), $inThirtyDays->toDateString()])
            ->count();
        $outOfStockCount = DB::table('inventory')->where('current_stock', 0)->count();

        // Get revenue statistics (total sales revenue from all sales)
        $totalRevenue = Sale::sum('total') ?? 0;

        // Get active users (count all users as active for now)
        // You can enhance this later to track actual active sessions
        $activeUsers = DB::table('users')->count();

        // Get recent inventory items
        $recentItems = DB::table('inventory')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get low stock items
        $lowStockItems = DB::table('inventory')
            ->where('current_stock', '<=', 5)
            ->limit(5)
            ->get();

        // Get expiring items
        $expiringItems = DB::table('inventory')
            ->whereNotNull('expiration_date')
            ->whereBetween('expiration_date', [$today->toDateString(), $inThirtyDays->toDateString()])
            ->limit(5)
            ->get();

        // Get status distribution
        $statusDistribution = DB::table('inventory')
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->orderBy('count', 'desc')
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalValue',
            'lowStockCount',
            'expiringSoonCount',
            'outOfStockCount',
            'totalRevenue',
            'activeUsers',
            'recentItems',
            'lowStockItems',
            'expiringItems',
            'statusDistribution'
        ));
    }

    /**
     * Get analytics data for dashboard charts
     */
    public function getAnalyticsData(Request $request)
    {
        $period = $request->input('period', '30'); // 7, 30, or 90 days
        
        $startDate = Carbon::now()->subDays((int) $period);
        
        // Sales data for the last N days
        $salesData = DB::table('sales')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as transactions'),
                DB::raw('SUM(total) as revenue')
            )
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        
        // Get items sold per day separately
        $itemsSoldData = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->select(
                DB::raw('DATE(sales.created_at) as date'),
                DB::raw('COALESCE(SUM(sale_items.quantity), 0) as items_sold')
            )
            ->where('sales.created_at', '>=', $startDate)
            ->groupBy('date')
            ->get()
            ->keyBy('date');
        
        // Merge items_sold into sales data
        foreach ($salesData as $sale) {
            $dateKey = is_object($sale->date) ? $sale->date->format('Y-m-d') : (string) $sale->date;
            $sale->items_sold = isset($itemsSoldData[$dateKey]) ? (int) $itemsSoldData[$dateKey]->items_sold : 0;
        }

        // Fill in missing dates with 0
        $allDates = [];
        $salesByDate = [];
        for ($i = 0; $i < (int) $period; $i++) {
            $date = Carbon::now()->subDays((int) $period - $i - 1)->format('Y-m-d');
            $allDates[] = $date;
            $salesByDate[$date] = [
                'date' => $date,
                'revenue' => 0,
                'transactions' => 0,
                'items_sold' => 0
            ];
        }

        foreach ($salesData as $sale) {
            $dateKey = is_object($sale->date) ? $sale->date->format('Y-m-d') : (string) $sale->date;
            if (isset($salesByDate[$dateKey])) {
                $salesByDate[$dateKey] = [
                    'date' => $dateKey,
                    'revenue' => (float) $sale->revenue,
                    'transactions' => (int) $sale->transactions,
                    'items_sold' => (int) $sale->items_sold
                ];
            }
        }

        $salesChartData = array_values($salesByDate);

        // Category distribution
        $categoryDistribution = DB::table('inventory')
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get();

        // Inventory status distribution
        $inventoryStatus = [
            'in_stock' => DB::table('inventory')->where('current_stock', '>', 5)->count(),
            'low_stock' => DB::table('inventory')->where('current_stock', '>', 0)->where('current_stock', '<=', 5)->count(),
            'out_of_stock' => DB::table('inventory')->where('current_stock', 0)->count(),
        ];

        // Top selling items (last 30 days)
        $topSellingItems = DB::table('sale_items')
            ->join('inventory', 'sale_items.inventory_id', '=', 'inventory.id')
            ->select(
                'inventory.id',
                'inventory.name',
                'inventory.barcode',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.line_total) as total_revenue')
            )
            ->where('sale_items.created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('inventory.id', 'inventory.name', 'inventory.barcode')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Revenue by payment method
        $paymentMethods = DB::table('sales')
            ->select('payment_method', DB::raw('SUM(total) as total'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('payment_method')
            ->get();

        return response()->json([
            'success' => true,
            'period' => $period,
            'sales_chart' => $salesChartData,
            'category_distribution' => $categoryDistribution,
            'inventory_status' => $inventoryStatus,
            'top_selling_items' => $topSellingItems,
            'payment_methods' => $paymentMethods,
        ]);
    }

    /**
     * Get notifications for out of stock, low stock, and on-demand items
     */
    public function getNotifications(Request $request)
    {
        try {
            $notifications = [];
            
            // Out of Stock Items
            $outOfStockItems = DB::table('inventory')
                ->where('current_stock', 0)
                ->where('status', 'active')
                ->select('id', 'name', 'barcode', 'current_stock')
                ->get();
            
            foreach ($outOfStockItems as $item) {
                $notifications[] = [
                    'type' => 'out_of_stock',
                    'priority' => 'high',
                    'icon' => '🔴',
                    'title' => 'Out of Stock',
                    'message' => $item->name . ' is out of stock',
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'barcode' => $item->barcode,
                    'timestamp' => Carbon::now()->toISOString()
                ];
            }
            
            $lowStockItems = DB::table('inventory')
                ->where('current_stock', '>', 0)
                ->where('current_stock', '<=', 5)
                ->where('status', 'active')
                ->select('id', 'name', 'barcode', 'current_stock')
                ->get();
            
            foreach ($lowStockItems as $item) {
                $notifications[] = [
                    'type' => 'low_stock',
                    'priority' => 'medium',
                    'icon' => '⚠️',
                    'title' => 'Low Stock',
                    'message' => $item->name . ' is running low (' . $item->current_stock . ' units remaining)',
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'barcode' => $item->barcode,
                    'current_stock' => $item->current_stock,
                    'minimum_stock' => 5, // hardcoded fallback since column doesn't exist
                    'timestamp' => Carbon::now()->toISOString()
                ];
            }
            
            // Expiring Soon Items (within 30 days)
            $today = Carbon::now();
            $inThirtyDays = Carbon::now()->addDays(30);
            $expiringSoonItems = DB::table('inventory')
                ->whereNotNull('expiration_date')
                ->whereBetween('expiration_date', [$today->toDateString(), $inThirtyDays->toDateString()])
                ->where('status', 'active')
                ->select('id', 'name', 'barcode', 'expiration_date', 'current_stock')
                ->get();
            
            foreach ($expiringSoonItems as $item) {
                $expirationDate = Carbon::parse($item->expiration_date);
                $daysUntilExpiry = $today->diffInDays($expirationDate, false);
                
                // Determine priority based on days until expiry
                $priority = 'medium';
                if ($daysUntilExpiry <= 7) {
                    $priority = 'high';
                } elseif ($daysUntilExpiry <= 14) {
                    $priority = 'medium';
                } else {
                    $priority = 'low';
                }
                
                $notifications[] = [
                    'type' => 'expiring_soon',
                    'priority' => $priority,
                    'icon' => '⏰',
                    'title' => 'Expiring Soon',
                    'message' => $item->name . ' is expiring in ' . $daysUntilExpiry . ' day' . ($daysUntilExpiry !== 1 ? 's' : '') . ' (' . $expirationDate->format('M d, Y') . ')',
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'barcode' => $item->barcode,
                    'expiration_date' => $item->expiration_date,
                    'days_until_expiry' => $daysUntilExpiry,
                    'current_stock' => $item->current_stock,
                    'timestamp' => Carbon::now()->toISOString()
                ];
            }
            
            // On-Demand Items (from ARIMA forecasting) - Only check items already low on stock for faster response
            // Check if Python is available before attempting forecasting
            $pythonAvailable = false;
            try {
                $pythonCheck = new Process(['python', '--version']);
                $pythonCheck->setTimeout(2);
                $pythonCheck->run();
                if ($pythonCheck->isSuccessful()) {
                    $pythonAvailable = true;
                } else {
                    $pythonCheck = new Process(['python3', '--version']);
                    $pythonCheck->setTimeout(2);
                    $pythonCheck->run();
                    if ($pythonCheck->isSuccessful()) {
                        $pythonAvailable = true;
                    }
                }
            } catch (\Exception $e) {
                // Python not available, skip forecasting
                $pythonAvailable = false;
            }
            
            if ($pythonAvailable) {
                try {
                    // Only check items that are already low stock or near minimum to save time
                    $candidateItems = DB::table('inventory')
                        ->where('status', 'active')
                        ->where(function($query) {
                            $query->whereRaw('current_stock <= minimum_stock + 10')
                                  ->orWhere('current_stock', '<=', 10);
                        })
                        ->select('id', 'name', 'barcode', 'current_stock', 'minimum_stock')
                        ->limit(20) // Limit to 20 items max to prevent timeout
                        ->get();
                    
                    if (count($candidateItems) > 0) {
                        $forecastingService = app(\App\Services\ForecastingService::class);
                        
                        foreach ($candidateItems as $item) {
                            try {
                                // Quick check: only forecast if item might need urgent reorder
                                if ($item->current_stock <= ($item->minimum_stock ?? 0) + 5) {
                                    $forecast = $forecastingService->forecast(
                                        $item->id,
                                        30,
                                        $item->current_stock,
                                        $item->minimum_stock ?? 0
                                    );
                                    
                                    if (isset($forecast['success']) && $forecast['success'] && isset($forecast['reorder_recommendations'])) {
                                        $reorder = $forecast['reorder_recommendations'];
                                        if (isset($reorder['should_reorder']) && $reorder['should_reorder'] && isset($reorder['urgency']) && $reorder['urgency'] === 'high') {
                                            $notifications[] = [
                                                'type' => 'on_demand',
                                                'priority' => 'high',
                                                'icon' => '📊',
                                                'title' => 'High Demand Forecast',
                                                'message' => $item->name . ' needs immediate reorder (Forecasted: ' . ($forecast['total_forecasted_demand'] ?? 0) . ' units)',
                                                'item_id' => $item->id,
                                                'item_name' => $item->name,
                                                'barcode' => $item->barcode,
                                                'recommended_quantity' => $reorder['recommended_quantity'] ?? 0,
                                                'days_until_empty' => $forecast['estimated_days_until_empty'] ?? 0,
                                                'timestamp' => Carbon::now()->toISOString()
                                            ];
                                        }
                                    }
                                }
                            } catch (\Exception $e) {
                                // Skip items that fail forecasting - don't slow down notifications
                                continue;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // If forecasting service fails, just skip on-demand notifications
                    // Don't log as error to avoid spam - this is expected if Python isn't properly set up
                }
            }
            
            // Sort by priority (high first) and timestamp
            usort($notifications, function($a, $b) {
                $priorityOrder = ['high' => 3, 'medium' => 2, 'low' => 1];
                $priorityDiff = ($priorityOrder[$b['priority']] ?? 0) - ($priorityOrder[$a['priority']] ?? 0);
                if ($priorityDiff !== 0) return $priorityDiff;
                return strcmp($b['timestamp'], $a['timestamp']);
            });
            
            return response()->json([
                'success' => true,
                'count' => count($notifications),
                'notifications' => $notifications
            ]);
        } catch (\Exception $e) {
            \Log::error('Notifications endpoint error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to load notifications: ' . $e->getMessage(),
                'count' => 0,
                'notifications' => []
            ], 500);
        }
    }

    /**
     * Get recent activity for dashboard
     */
    public function getRecentActivity(Request $request)
    {
        $limit = $request->input('limit', 10);

        $activities = [];

        // Recent sales
        $recentSales = DB::table('sales')
            ->join('users', 'sales.user_id', '=', 'users.id')
            ->select(
                'sales.id',
                'sales.total',
                'sales.customer_name',
                'sales.created_at',
                'users.name as user_name'
            )
            ->orderBy('sales.created_at', 'desc')
            ->limit($limit)
            ->get();

        foreach ($recentSales as $sale) {
            $activities[] = [
                'type' => 'sale',
                'icon' => '💰',
                'title' => 'New Sale',
                'description' => 'Sale of $' . number_format($sale->total, 2) . ($sale->customer_name ? ' to ' . $sale->customer_name : ''),
                'user' => $sale->user_name,
                'time' => Carbon::parse($sale->created_at)->diffForHumans(),
                'timestamp' => $sale->created_at,
            ];
        }

        // Recent inventory updates (items with low stock or new items)
        $recentInventory = DB::table('inventory')
            ->select('id', 'name', 'current_stock', 'created_at', 'updated_at')
            ->where(function($query) {
                $query->where('current_stock', '<=', 5)
                      ->orWhere('updated_at', '>=', Carbon::now()->subDays(7));
            })
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentInventory as $item) {
            if ($item->current_stock <= 5) {
                $activities[] = [
                    'type' => 'inventory',
                    'icon' => '⚠️',
                    'title' => 'Low Stock Alert',
                    'description' => $item->name . ' is running low (' . $item->current_stock . ' units)',
                    'user' => 'System',
                    'time' => Carbon::parse($item->updated_at)->diffForHumans(),
                    'timestamp' => $item->updated_at,
                ];
            }
        }

        // Sort by timestamp and limit
        usort($activities, function($a, $b) {
            return strtotime($b['timestamp']) - strtotime($a['timestamp']);
        });

        return response()->json([
            'success' => true,
            'activities' => array_slice($activities, 0, $limit),
        ]);
    }

    

    public function getCashierStats()
    {
        $today = Carbon::today();
        
        $stats = [
            'today_sales' => DB::table('sales')
                ->whereDate('created_at', $today)
                ->sum('total'),
            'today_transactions' => DB::table('sales')
                ->whereDate('created_at', $today)
                ->count(),
            'cash_in' => DB::table('cash_movements')
                ->where('type', 'cash_in')
                ->whereDate('created_at', $today)
                ->sum('amount'),
            'cash_out' => DB::table('cash_movements')
                ->where('type', 'cash_out')
                ->whereDate('created_at', $today)
                ->sum('amount'),
            'low_stock_count' => DB::table('inventory')
                ->where('current_stock', '<=', 5)
                ->where('current_stock', '>', 0)
                ->count(),
            'out_of_stock_count' => DB::table('inventory')
                ->where('current_stock', 0)
                ->count()
        ];

        return response()->json($stats);
    }
}
