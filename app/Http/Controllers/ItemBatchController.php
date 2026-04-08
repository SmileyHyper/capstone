<?php

namespace App\Http\Controllers;

use App\Models\ItemBatch;
use App\Models\Inventory;
use Illuminate\Http\Request;

class ItemBatchController extends Controller
{
    public function apiIndex(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $status = $request->input('status', 'all');
        $perPage = $request->input('per_page', 15);
        $page = $request->input('page', 1);

        $batchesQuery = ItemBatch::with('inventory');

        if ($search) {
            $batchesQuery->where(function ($query) use ($search) {
                $query->where('batch_number', 'like', '%' . $search . '%')
                      ->orWhereHas('inventory', function ($q) use ($search) {
                          $q->where('name', 'like', '%' . $search . '%')
                            ->orWhere('barcode', 'like', '%' . $search . '%');
                      });
            });
        }

        if ($category) {
            $batchesQuery->whereHas('inventory', function ($query) use ($category) {
                $query->where('category', $category);
            });
        }

        if ($status !== 'all') {
            if ($status === 'expired') {
                $batchesQuery->where(function ($query) {
                    $query->where('expiration_date', '<', now())
                          ->orWhere('status', 'expired');
                });
            } elseif ($status === 'expiring_soon') {
                $batchesQuery->whereBetween('expiration_date', [now(), now()->addDays(7)])
                            ->where('status', 'active');
            } else {
                $batchesQuery->where('status', $status);
            }
        }

        $batches = $batchesQuery
            ->orderByDesc('created_at')
            ->paginate($perPage, ['*'], 'page', $page);

        $categories = Inventory::whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return response()->json([
            'data' => $batches->map(function ($batch) {
                $inventory = $batch->inventory;
                return [
                    'id' => $batch->id,
                    'batch_number' => $batch->batch_number ?? 'N/A',
                    'product_name' => $inventory ? $inventory->name : 'N/A',
                    'barcode' => $inventory ? $inventory->barcode : 'N/A',
                    'category' => $inventory ? $inventory->category : 'Uncategorized',
                    'quantity' => $batch->quantity,
                    'remaining_quantity' => $batch->remaining_quantity,
                    'expiration_date' => $batch->expiration_date ? $batch->expiration_date->format('M d, Y') : 'N/A',
                    'manufacturing_date' => $batch->manufacturing_date ? $batch->manufacturing_date->format('M d, Y') : 'N/A',
                    'supplier' => $batch->supplier ?? 'N/A',
                    'cost_price' => $batch->cost_price ? number_format($batch->cost_price, 2) : 'N/A',
                    'status' => $batch->status,
                    'is_expired' => $batch->is_expired,
                    'days_until_expiration' => $batch->days_until_expiration,
                    'created_at' => $batch->created_at->format('M d, Y H:i'),
                ];
            }),
            'current_page' => $batches->currentPage(),
            'from' => $batches->firstItem(),
            'to' => $batches->lastItem(),
            'total' => $batches->total(),
            'per_page' => $batches->perPage(),
            'last_page' => $batches->lastPage(),
            'categories' => $categories,
        ]);
    }
}

