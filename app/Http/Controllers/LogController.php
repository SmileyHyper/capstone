<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Log;
use App\Models\Sale;
use Carbon\Carbon;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $perPage = max(1, (int) $request->query('per_page', 10));
        $page = max(1, (int) $request->query('page', 1));
        $search = trim((string) $request->query('search', ''));

        $query = Log::query()->with('user')->orderByDesc('time_in');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $total = (clone $query)->count();
        $logs = $query->forPage($page, $perPage)->get();

        $data = $logs->map(function (Log $log) {
            return [
                'id' => $log->id,
                'user_id' => $log->user_id,
                'name' => $log->name,
                'user_email' => optional($log->user)->email,
                'time_in' => optional($log->time_in)->toDateTimeString(),
                'time_out' => optional($log->time_out)->toDateTimeString(),
                'total_sales' => $log->total_sales !== null ? (float) $log->total_sales : null,
            ];
        });

        return response()->json([
            'data' => $data,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
            'from' => $total === 0 ? 0 : (($page - 1) * $perPage + 1),
            'to' => min($total, $page * $perPage),
        ]);
    }
    public function status()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $exists = Log::where('user_id', $user->id)
            ->whereDate('time_in', $today)
            ->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'timed_in' => (bool) $exists,
            ],
            'timed_in_today' => $exists, // backward compatibility
        ]);
    }

    public function timeIn(Request $request)
    {
        $user = Auth::user();

        $validator = \Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Close any previously open shifts (no time_out yet)
        Log::where('user_id', $user->id)
            ->whereNull('time_out')
            ->update(['time_out' => now()->subSecond()]);

        $log = Log::create([
            'user_id' => $user->id,
            'name' => $request->input('name'),
            'time_in' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Time in recorded',
            'data' => $log,
        ]);
    }

    public function summary()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Get today's time-in record for the user
        $log = Log::where('user_id', $user->id)
            ->whereDate('time_in', $today)
            ->latest('time_in')
            ->first();

        // Compute total sales for this cashier from time-in (shift-based); fallback to today if no log yet
        $timeInStart = $log && $log->time_in ? Carbon::parse($log->time_in) : $today->copy()->startOfDay();
        $totalSales = Sale::where('user_id', $user->id)
            ->where('created_at', '>=', $timeInStart)
            ->where('created_at', '<=', now())
            ->sum('total');

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $user->name,
                'now' => now()->toDateTimeString(),
                'total_sales' => (float) $totalSales,
                'has_log' => (bool) $log,
            ],
        ]);
    }

    public function timeOut(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Find today's log
        $log = Log::where('user_id', $user->id)
            ->whereDate('time_in', $today)
            ->latest('time_in')
            ->first();

        if (!$log) {
            return response()->json([
                'success' => false,
                'message' => 'No time-in record found for today',
            ], 404);
        }

        // Calculate total sales for this cashier within the current shift (from time-in to now)
        $timeInStart = $log && $log->time_in ? Carbon::parse($log->time_in) : $today->copy()->startOfDay();
        $totalSales = Sale::where('user_id', $user->id)
            ->where('created_at', '>=', $timeInStart)
            ->where('created_at', '<=', now())
            ->sum('total');

        $log->update([
            'time_out' => now(),
            'total_sales' => $totalSales,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Time out recorded',
            'data' => $log,
        ]);
    }
}


