<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Skip subscription check for admins
        if ($user->role === User::ROLE_ADMIN) {
            return $next($request);
        }

        // Check if user has active subscription
        if (!$user->hasActiveSubscription()) {
            return redirect()->route('purchase-membership');
        }

        return $next($request);
    }
}