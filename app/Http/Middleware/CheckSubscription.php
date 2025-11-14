<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSubscription
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->get('auth_user');
        
        if (!$user->subscription || !$user->subscription->is_active) {
            return response()->json(['error' => 'Abonnement inactif'], 403);
        }

        if ($user->subscription->expires_at && $user->subscription->expires_at->isPast()) {
            return response()->json(['error' => 'Abonnement expiré'], 403);
        }

        return $next($request);
    }
}