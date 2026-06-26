<?php

use App\Livewire\Pages\LandingPage;
use App\Livewire\Forms\Auth\RegisterTenantForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', LandingPage::class)
    ->name('home')
    ->middleware(['web'])
    ->withoutMiddleware([\App\Http\Middleware\InitializeTenancyByDomain::class]);

Route::middleware(['web_with_localization'])
    ->group(function () {
        Route::view('/offline', 'offline');
        Route::get('/serviceworker.js', function () {
            return response()->file(public_path('serviceworker.js'))
                ->header('Content-Type', 'application/javascript');
        });
        Route::get('/auth/register', RegisterTenantForm::class)->name('auth.register');
    });

Route::middleware([
    'web',
])
    ->prefix('superadmin')
    ->withoutMiddleware([\App\Http\Middleware\InitializeTenancyByDomain::class, \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class])
    ->group(function () {
        // Filament will handle all superadmin panel routes
    });
