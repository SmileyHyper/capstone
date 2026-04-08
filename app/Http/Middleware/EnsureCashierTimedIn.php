<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Log;

class EnsureCashierTimedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('welcome');
        }

        // Admins are not subject to time-in requirement
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return $next($request);
        }

        // Only enforce for cashiers
        if (method_exists($user, 'isCashier') && $user->isCashier()) {
            $timedIn = Log::where('user_id', $user->id)
                ->whereDate('time_in', today())
                ->exists();

            if (!$timedIn) {
                // Redirect to scan page where the blocking time-in modal is shown
                return redirect()->route('cashier.scan')
                    ->with('error', 'Please time in before accessing this page.');
            }
        }

        return $next($request);
    }
}


