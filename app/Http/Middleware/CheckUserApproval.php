<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserApproval
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Allow main admin to access everything
        if ($user->isMainAdmin()) {
            return $next($request);
        }
        
        // Check if user is approved
        if (!$user->isApproved()) {
            // Allow access to pending dashboard and logout routes
            $allowedRoutes = [
                'dashboard.pending',
                'logout',
                'profile.index',
                'profile.update',
                'help-center.index',
                'help-center.article',
                'help-center.category'
            ];
            
            $currentRoute = $request->route()->getName();
            
            if (in_array($currentRoute, $allowedRoutes)) {
                return $next($request);
            }
            
            // Redirect to pending dashboard with message
            if ($user->isRejected()) {
                return redirect()->route('dashboard.pending')
                    ->with('error', 'Your account has been rejected. Please contact the administrator for more information.');
            }
            
            return redirect()->route('dashboard.pending')
                ->with('info', 'Your account is pending approval. You have limited access until approved by an administrator.');
        }
        
        // Check if user is active
        if (!$user->is_active) {
            return redirect()->route('dashboard.pending')
                ->with('error', 'Your account has been deactivated. Please contact the administrator.');
        }
        
        return $next($request);
    }
}
