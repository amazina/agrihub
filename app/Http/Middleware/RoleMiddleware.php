<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Get the authenticated user
        $user = Auth::user();

        // Check if user's role is in the allowed roles
        if (!in_array($user->role, $roles)) {
            // Redirect based on user role
            switch ($user->role) {
                case 'farmer':
                    return redirect()->route('farmers')->with('error', 'You do not have permission to access that page.');
                case 'buyer':
                    return redirect()->route('buyers')->with('error', 'You do not have permission to access that page.');
                case 'financial':
                    return redirect()->route('buyers')->with('error', 'You do not have permission to access that page.');
                case 'admin':
                    return redirect()->route('dashboard')->with('error', 'You do not have permission to access that page.');
                default:
                    return redirect()->route('home')->with('error', 'You do not have permission to access that page.');
            }
        }

        return $next($request);
    }
}