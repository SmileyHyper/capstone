<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function dashboard()
    {
        // Get today's sales data
        $todaySales = DB::table('sales')
            ->whereDate('created_at', today())
            ->sum('total');

        $todayTransactions = DB::table('sales')
            ->whereDate('created_at', today())
            ->count();

        // Get cash flow data
        $cashIn = DB::table('cash_movements')
            ->where('type', 'cash_in')
            ->whereDate('created_at', today())
            ->sum('amount');

        $cashOut = DB::table('cash_movements')
            ->where('type', 'cash_out')
            ->whereDate('created_at', today())
            ->sum('amount');

        $netCashFlow = $cashIn - $cashOut;

        // Get stock alerts
        $lowStockItems = Inventory::where('current_stock', '<=', 5)
            ->where('current_stock', '>', 0)
            ->orderBy('current_stock', 'asc')
            ->get();

        $outOfStockItems = Inventory::where('current_stock', 0)->get();

        // Get recent transactions
        $recentTransactions = Sale::whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $lowStockCount = $lowStockItems->count();
        $outOfStockCount = $outOfStockItems->count();

        return view('cashier.dashboard', compact(
            'todaySales',
            'todayTransactions',
            'cashIn',
            'cashOut',
            'netCashFlow',
            'lowStockItems',
            'outOfStockItems',
            'lowStockCount',
            'outOfStockCount',
            'recentTransactions'
        ));
    }

    public function cashManagement()
    {
        // Get today's cash flow data
        $cashInToday = DB::table('cash_movements')
            ->where('type', 'cash_in')
            ->whereDate('created_at', today())
            ->sum('amount');

        $cashOutToday = DB::table('cash_movements')
            ->where('type', 'cash_out')
            ->whereDate('created_at', today())
            ->sum('amount');

        $netCashFlow = $cashInToday - $cashOutToday;

        $cashInCount = DB::table('cash_movements')
            ->where('type', 'cash_in')
            ->whereDate('created_at', today())
            ->count();

        $cashOutCount = DB::table('cash_movements')
            ->where('type', 'cash_out')
            ->whereDate('created_at', today())
            ->count();

        // Get recent cash transactions
        $recentTransactions = DB::table('cash_movements')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('cashier.cash-management', compact(
            'cashInToday',
            'cashOutToday',
            'netCashFlow',
            'cashInCount',
            'cashOutCount',
            'recentTransactions'
        ));
    }

    public function transactions()
    {
        // Get today's transactions
        $transactions = Sale::whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('cashier.transactions', compact('transactions'));
    }

    public function salesSummary()
    {
        // Get today's sales summary
        $todaySales = DB::table('sales')
            ->whereDate('created_at', today())
            ->sum('total');

        $todayTransactions = DB::table('sales')
            ->whereDate('created_at', today())
            ->count();

        $cashIn = DB::table('cash_movements')
            ->where('type', 'cash_in')
            ->whereDate('created_at', today())
            ->sum('amount');

        $cashOut = DB::table('cash_movements')
            ->where('type', 'cash_out')
            ->whereDate('created_at', today())
            ->sum('amount');

        return view('cashier.sales-summary', compact(
            'todaySales',
            'todayTransactions',
            'cashIn',
            'cashOut'
        ));
    }
}