<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ItemLogController;
use App\Http\Controllers\ItemBatchController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', function () {
    return redirect()->route('welcome');
});

// Authentication routes
Route::get('/welcome', [AuthController::class, 'showLogin'])->name('welcome');
Route::post('/welcome', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    
    // Dashboard stats
    Route::get('/dashboard/stats', [InventoryController::class, 'getDashboardStats'])->name('dashboard.stats');
    
    // Inventory routes - specific routes must come before resource routes
    Route::get('/inventory/search', [InventoryController::class, 'search'])->name('inventory.search');
    Route::post('/inventory/search/barcode', [InventoryController::class, 'searchByBarcode'])->name('inventory.search.barcode');
    Route::post('/inventory/quick-add', [InventoryController::class, 'quickAdd'])->name('inventory.quick-add');
    Route::get('/inventory/check-barcode/{barcode}', [InventoryController::class, 'checkBarcode'])->name('inventory.check-barcode');
    Route::get('/api/inventory/check-barcode/{barcode}', [InventoryController::class, 'checkBarcode'])->name('api.inventory.check-barcode');
    Route::resource('inventory', InventoryController::class);

    // Sales routes
    Route::post('/sales/checkout', [SalesController::class, 'checkout'])->name('sales.checkout');
    Route::post('/sales/cash-movement', [SalesController::class, 'cashMovement'])->name('sales.cash_movement');
    Route::get('/sales/daily-summary', [SalesController::class, 'dailySummary'])->name('sales.daily_summary');
    Route::get('/sales/receipt/{saleId}', [SalesController::class, 'generateReceipt'])->name('sales.receipt');
    
    // Cashier-specific routes
    // Scanner must be accessible even before time-in to show the blocking modal
    Route::get('/cashier/scan', function() { return view('cashier.scan'); })->name('cashier.scan');
    Route::middleware('cashier.timed_in')->group(function () {
        Route::get('/cashier/transactions', [CashierController::class, 'transactions'])->name('cashier.transactions');
        Route::get('/cashier/cash-management', [CashierController::class, 'cashManagement'])->name('cashier.cash-management');
        Route::get('/cashier/sales-summary', [CashierController::class, 'salesSummary'])->name('cashier.sales-summary');
    });
    
    // Enhanced cashier functionality routes
    Route::get('/cashier/quick-sale', function() { return view('cashier.quick-sale'); })->name('cashier.quick-sale');
    Route::post('/cashier/quick-sale', [SalesController::class, 'quickSale'])->name('cashier.quick-sale.process');
    Route::get('/cashier/stock-alerts', [InventoryController::class, 'stockAlerts'])->name('cashier.stock-alerts');
    Route::get('/cashier/product-search', [InventoryController::class, 'productSearch'])->name('cashier.product-search');
    Route::post('/cashier/product-search', [InventoryController::class, 'searchProducts'])->name('cashier.product-search.ajax');
    
    // Cash management routes
    Route::post('/cashier/cash-transaction', [InventoryController::class, 'cashTransaction'])->middleware('cashier.timed_in')->name('cashier.cash-transaction');
    
    // API routes for AJAX calls
    Route::get('/api/cashier/stock-alerts', [InventoryController::class, 'stockAlerts'])->name('api.cashier.stock-alerts');
    Route::get('/api/cashier/product-search', [InventoryController::class, 'searchProducts'])->name('api.cashier.product-search');
    Route::get('/api/cashier/dashboard-stats', [AuthController::class, 'getCashierStats'])->name('api.cashier.dashboard-stats');

    // Logs (time-in/out) routes
    Route::get('/api/logs/status', [LogController::class, 'status'])->name('api.logs.status');
    Route::post('/api/logs/time-in', [LogController::class, 'timeIn'])->name('api.logs.time-in');
    Route::get('/api/logs/summary', [LogController::class, 'summary'])->name('api.logs.summary');
    Route::post('/api/logs/time-out', [LogController::class, 'timeOut'])->name('api.logs.time-out');
    Route::get('/api/logs', [LogController::class, 'index'])->name('api.logs.index');
    Route::get('/items-logs', [ItemLogController::class, 'index'])->name('items.logs');
    Route::get('/api/items-logs', [ItemLogController::class, 'apiIndex'])->name('api.items-logs.index');
    Route::get('/api/item-batches', [ItemBatchController::class, 'apiIndex'])->name('api.item-batches.index');
    
    // API routes for inventory popup
    Route::get('/api/inventory', [InventoryController::class, 'apiIndex'])->name('api.inventory.index');
    Route::get('/api/inventory/{id}', [InventoryController::class, 'apiShow'])->name('api.inventory.show');
    Route::post('/api/inventory', [InventoryController::class, 'apiStore'])->name('api.inventory.store');
    Route::put('/api/inventory/{id}', [InventoryController::class, 'apiUpdate'])->name('api.inventory.update');
    Route::delete('/api/inventory/{id}', [InventoryController::class, 'apiDestroy'])->name('api.inventory.destroy');
    
    // Process transaction route (requires auth)
    Route::post('/cashier/process-transaction', [InventoryController::class, 'processTransaction'])->middleware('cashier.timed_in')->name('cashier.process-transaction');
    
    // User management routes
    Route::get('/api/users', [UserController::class, 'index'])->name('api.users.index');
    Route::post('/api/users', [UserController::class, 'store'])->name('api.users.store');
    Route::put('/api/users/{id}', [UserController::class, 'update'])->name('api.users.update');
    Route::delete('/api/users/{id}', [UserController::class, 'destroy'])->name('api.users.destroy');
    
    // Reports routes
    Route::get('/api/reports/expiring-items', [ReportsController::class, 'expiringItems'])->name('api.reports.expiring-items');
    Route::get('/api/reports/reorder-recommendations', [ReportsController::class, 'reorderRecommendations'])->name('api.reports.reorder-recommendations');
    Route::post('/api/reports/reorder-recommendations/order', [ReportsController::class, 'placeReorder'])->name('api.reports.reorder.place');
    Route::get('/api/reports/daily-sales', [ReportsController::class, 'dailySales'])->name('api.reports.daily-sales');
    Route::get('/api/reports/monthly-sales', [ReportsController::class, 'monthlySales'])->name('api.reports.monthly-sales');
    Route::get('/api/reports/stock-management', [ReportsController::class, 'stockManagement'])->name('api.reports.stock-management');
    Route::post('/reports/generate-pdf', [ReportController::class, 'generatePdf'])->name('reports.generate-pdf');
    
    // Forecasting routes
    Route::get('/api/reports/forecast/{inventoryId}', [ReportsController::class, 'arimaForecast'])->name('api.reports.forecast');
    Route::get('/api/reports/forecast-batch', [ReportsController::class, 'batchArimaForecast'])->name('api.reports.forecast-batch');
    Route::get('/api/reports/forecast-summary', [ReportsController::class, 'forecastSummary'])->name('api.reports.forecast-summary');
    Route::get('/api/reports/forecasting-report', [ReportsController::class, 'forecastingReport'])->name('api.reports.forecasting-report');
    
    // Dashboard analytics routes
    Route::get('/api/dashboard/analytics', [AuthController::class, 'getAnalyticsData'])->name('api.dashboard.analytics');
    Route::get('/api/dashboard/recent-activity', [AuthController::class, 'getRecentActivity'])->name('api.dashboard.recent-activity');
    Route::get('/api/dashboard/notifications', [AuthController::class, 'getNotifications'])->name('api.dashboard.notifications');
    
    // Tab-style fallback pages for popup content
    Route::view('/users', 'tabs.users')->name('users.index');
    Route::view('/reports', 'tabs.reports')->name('reports.index');
    Route::view('/stocks', 'tabs.stocks')->name('stocks.index');
    Route::view('/logs', 'tabs.logs')->name('logs.index');
    Route::view('/settings', 'tabs.settings')->name('settings.index');
});


// Test route without authentication
Route::get('/test-inventory', function() {
    $inventory = App\Models\Inventory::first();
    return response()->json([
        'count' => App\Models\Inventory::count(),
        'sample' => $inventory ? $inventory->toArray() : null
    ]);
});

