<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\ItemLog;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Stock;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalesController extends Controller
{
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.inventory_id' => 'required|exists:inventory,id',
            'items.*.quantity' => 'required|integer|min:1',
            'cash_tendered' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $itemsWithPrice = [];
            foreach ($validated['items'] as $line) {
                $product = Inventory::lockForUpdate()->findOrFail($line['inventory_id']);
                if ($product->current_stock < $line['quantity']) {
                    abort(422, 'Insufficient stock for ' . $product->name);
                }
                $lineTotal = $product->selling_price * $line['quantity'];
                $subtotal += $lineTotal;
                $itemsWithPrice[] = [
                    'inventory' => $product,
                    'quantity' => $line['quantity'],
                    'unit_price' => $product->selling_price,
                    'line_total' => $lineTotal,
                ];
            }

            $discount = $validated['discount'] ?? 0;
            $tax = $validated['tax'] ?? 0;
            $total = max(0, $subtotal - $discount + $tax);

            if ($validated['cash_tendered'] < $total) {
                abort(422, 'Cash tendered is less than total.');
            }

            $saleId = DB::table('sales')->insertGetId([
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'cash_tendered' => $validated['cash_tendered'],
                'change_due' => $validated['cash_tendered'] - $total,
                'payment_method' => $validated['payment_method'] ?? 'cash',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($itemsWithPrice as $item) {
                DB::table('sale_items')->insert([
                    'sale_id' => $saleId,
                    'inventory_id' => $item['inventory']->id,
                    'name' => $item['inventory']->name,
                    'barcode' => $item['inventory']->barcode,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $previous = Schema::hasColumn('inventory', 'current_stocks')
                    ? (int) $item['inventory']->current_stocks
                    : (int) $item['inventory']->current_stock;
                $item['inventory']->decrement('current_stock', $item['quantity']);
                $left = $item['inventory']->fresh()->current_stock;
                
                // Log stock deduction in items_logs table
                try {
                    $latestItem = Item::where('inventory_id', $item['inventory']->id)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    
                    if ($latestItem) {
                        ItemLog::create([
                            'item_id' => $latestItem->id,
                            'inventory_id' => $item['inventory']->id,
                            'product_name' => $item['inventory']->name,
                            'category' => $item['inventory']->category,
                            'stocks_left' => $left,
                            'expiration_date' => $item['inventory']->expiration_date,
                            'batch_number' => $latestItem->batch_number,
                            'action' => 'deducted',
                        ]);
                    }
                } catch (\Throwable $e) {
                    // Log error but don't block transaction
                    Log::error('Failed to log stock deduction in SalesController', [
                        'inventory_id' => $item['inventory']->id,
                        'error' => $e->getMessage()
                    ]);
                }

                // Ensure single row per barcode in stocks table; update cumulative values
                $barcode = $item['inventory']->barcode;
                $qtySold = (int) $item['quantity'];

                $stock = Stock::firstOrNew(['barcode' => $barcode]);
                $stock->inventory_id = $item['inventory']->id;
                $stock->sale_id = $saleId;
                $stock->name = $item['inventory']->name;
                $stock->previous_stock = $previous;
                $stock->quantity_sold = (int) ($stock->exists ? $stock->quantity_sold : 0) + $qtySold;
                $stock->stocks_left = $left;
                $stock->save();
            }

            return response()->json([
                'success' => true,
                'sale_id' => $saleId,
                'total' => $total,
                'change_due' => $validated['cash_tendered'] - $total,
            ]);
        });
    }

    public function cashMovement(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:cash_in,cash_out',
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'nullable|string|max:255',
        ]);

        DB::table('cash_movements')->insert([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function dailySummary(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $summary = DB::table('sales')
            ->selectRaw('count(*) as transactions, sum(total) as total_sales, sum(cash_tendered) as total_cash, sum(change_due) as total_change')
            ->whereDate('created_at', $date)
            ->first();

        $cashIn = DB::table('cash_movements')->where('type', 'cash_in')->whereDate('created_at', $date)->sum('amount');
        $cashOut = DB::table('cash_movements')->where('type', 'cash_out')->whereDate('created_at', $date)->sum('amount');

        return response()->json([
            'date' => $date,
            'transactions' => (int) ($summary->transactions ?? 0),
            'total_sales' => (float) ($summary->total_sales ?? 0),
            'total_cash' => (float) ($summary->total_cash ?? 0),
            'total_change' => (float) ($summary->total_change ?? 0),
            'cash_in' => (float) $cashIn,
            'cash_out' => (float) $cashOut,
        ]);
    }

    public function quickSale(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'cash_tendered' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated) {
            $total = $validated['price'] * $validated['quantity'];
            
            if ($validated['cash_tendered'] < $total) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cash tendered is less than total amount.'
                ], 422);
            }

            $saleId = DB::table('sales')->insertGetId([
                'user_id' => Auth::id(),
                'subtotal' => $total,
                'discount' => 0,
                'tax' => 0,
                'total' => $total,
                'cash_tendered' => $validated['cash_tendered'],
                'change_due' => $validated['cash_tendered'] - $total,
                'payment_method' => 'cash',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create a sale item record
            DB::table('sale_items')->insert([
                'sale_id' => $saleId,
                'inventory_id' => null, // No specific inventory item for quick sales
                'name' => $validated['product_name'],
                'sku' => 'QUICK-' . time(),
                'barcode' => null,
                'quantity' => $validated['quantity'],
                'unit_price' => $validated['price'],
                'line_total' => $total,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'sale_id' => $saleId,
                'total' => $total,
                'change_due' => $validated['cash_tendered'] - $total,
            ]);
        });
    }

    public function generateReceipt($saleId)
    {
        $sale = Sale::with(['saleItems', 'user'])->findOrFail($saleId);
        
        return response()->json([
            'success' => true,
            'receipt' => [
                'sale_id' => $sale->id,
                'date' => $sale->created_at->format('M d, Y H:i'),
                'cashier' => $sale->user->name,
                'items' => $sale->saleItems->map(function ($item) {
                    return [
                        'name' => $item->name,
                        'barcode' => $item->barcode,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'line_total' => $item->line_total,
                    ];
                }),
                'subtotal' => $sale->subtotal,
                'discount' => $sale->discount,
                'tax' => $sale->tax,
                'total' => $sale->total,
                'cash_tendered' => $sale->cash_tendered,
                'change_due' => $sale->change_due,
                'payment_method' => $sale->payment_method,
            ]
        ]);
    }
}


