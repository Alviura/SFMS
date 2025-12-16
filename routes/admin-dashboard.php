<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes
|--------------------------------------------------------------------------
|
| Here are all routes for the comprehensive admin dashboard system.
| All routes are protected by auth middleware.
|
*/

Route::middleware(['auth'])->group(function () {
    
    // Main Admin Dashboard
    Route::get('/admin/dashboard', function () {
        return view('dashboard.admin-dashboard');
    })->name('admin.dashboard');
    
    // Alternative route for home/dashboard redirect
    Route::get('/dashboard', function () {
        // Check user role and redirect to appropriate dashboard
        if (auth()->check()) {
            // If user has admin role, show comprehensive dashboard
            if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('farm_manager')) {
                return view('dashboard.admin-dashboard');
            }
            // Otherwise show poultry dashboard
            return redirect()->route('poultry.dashboard');
        }
        return redirect()->route('login');
    })->name('dashboard');
    
});
