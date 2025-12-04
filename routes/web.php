<?php

use App\Http\Controllers\Api\CheckInController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

// [ADMIN] Routes
Route::middleware(['auth', 'verified', 'role:_ADMIN_'])->group(function () {

    Volt::route('events/create', 'events.create-update-event')->name('events.create');
    Volt::route('events/{event:slug}/edit', 'events.create-update-event')->name('events.edit');

    Route::prefix('members')->group(function () {
        Volt::route('', 'members.member-list')->name('members.index');
        Volt::route('{user}/edit', 'members.update-member')->name('members.edit');
        Volt::route('{user}/password', 'members.change-password')->name('members.password');
    });

    Volt::route('check-ins', 'check-ins.check-in-list')->name('check-ins.index');
    Volt::route('orders', 'orders.order-list')->name('orders.index');
});

// [PUBLIC] Member Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Orders viewable by both admin and regular users
    Volt::route('orders/{order:invoice_number}', 'orders.view-order')
        ->name('orders.show');

    Route::middleware('member')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Volt::route('events', 'events.event-list')->name('events.index');
        Volt::route('events/{event:slug}', 'events.view-event')->name('events.show');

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
});

Route::middleware('non-member')->group(function () {
    Volt::route('purchase-membership', 'purchase-subscription')
        ->name('purchase-membership');

    Volt::route('checkout/{plan}', 'checkout-subscription')
        ->name('checkout-subscription');
});

Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return view('home', [
            'plans' => \App\Models\Subscription::getPlans()
        ]);
    })->name('home');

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

// Payment Gateway Webhook (should be excluded from CSRF verification)
Route::post('/webhook/payment', [\App\Http\Controllers\PaymentWebhookController::class, 'handle'])
    ->name('payment.webhook');