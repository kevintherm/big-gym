<?php

use App\Http\Controllers\Api\CheckInController;
use App\Http\Controllers\DashboardController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/test', function () {
    return Auth::user();
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'check.subscription'])
    ->name('dashboard');

Volt::route('purchase-membership', 'purchase-subscription')
    ->middleware(['auth', 'verified'])
    ->name('purchase-membership');

Volt::route('checkout/success', 'checkout-success')
    ->middleware(['auth', 'verified'])
    ->name('checkout.success');

Volt::route('checkout/{plan}', 'checkout-subscription')
    ->middleware(['auth', 'verified'])
    ->name('checkout-subscription');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session(['locale' => $locale]);
    }

    return back();
})->name('lang.switch');

// API Routes for efficient check-in
Route::middleware(['auth:sanctum'])->prefix('api')->group(function () {
    Route::post('/check-in', [CheckInController::class, 'store']);
    Route::get('/check-in/status', [CheckInController::class, 'status']);
});
