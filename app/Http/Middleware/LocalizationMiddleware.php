<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class LocalizationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip table checks for admin routes to avoid database connection issues
        if ($request->is('admin/*') || $request->is('admin')) {
            // Check if locale is in session (user selected language) - this takes priority
            if ($request->session()->has('locale')) {
                $locale = $request->session()->get('locale');
            } elseif ($request->has('locale')) {
                // Check if locale is in URL parameter
                $locale = $request->get('locale');
                $request->session()->put('locale', $locale);
            } else {
                // Default to French
                $locale = 'fr';
            }
            
            config(['app.locale' => $locale]);
            app()->setLocale($locale);

            return $next($request);
        }

        try {
            // Check if either users or admins table exists (for super admin)
            if (! Schema::hasTable('users') && ! Schema::hasTable('admins')) {
                return $next($request);
            }
        } catch (\Exception $e) {
            // If schema check fails, continue with default locale
            config(['app.locale' => 'fr']);
            app()->setLocale('fr');
            return $next($request);
        }
        
        // Check if locale is in session (user selected language) - this takes priority
        if ($request->session()->has('locale')) {
            $locale = $request->session()->get('locale');
        } elseif ($request->has('locale')) {
            // Check if locale is in URL parameter
            $locale = $request->get('locale');
            $request->session()->put('locale', $locale);
        } else {
            // Default to French
            $locale = 'fr';
        }
        
        // Only use user profile locale if session locale is not set and users table exists
        try {
            $user = auth()->user();
            if ($user && Schema::hasTable('users') && $user->profile && !$request->session()->has('locale')) {
                $locale = $user->profile->locale ?? $locale;
            }
        } catch (\Exception $e) {
            // If user profile check fails, continue with current locale
        }
        
        config(['app.locale' => $locale]);
        app()->setLocale($locale);

        return $next($request);
    }
}
