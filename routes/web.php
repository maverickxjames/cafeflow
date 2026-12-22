<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KitchenController;
use App\Livewire\Customer\DigitalMenu;
use App\Livewire\Customer\Cart;
use App\Livewire\Customer\OrderTracking;
use App\Livewire\Customer\FeedbackPage;
use App\Livewire\Kitchen\Dashboard as KitchenDashboard;

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', \App\Livewire\Auth\Login::class)->name('login');
    Route::get('/onboard', \App\Livewire\Auth\OnboardRestaurant::class)->name('onboard');
});

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/onboard/status', function () {
        $restaurant = auth()->user()->currentRestaurant();
        if (!$restaurant) {
            return redirect('/');
        }
        if ($restaurant->status === 'approved') {
            return redirect()->route('owner.dashboard');
        }
        return view('auth.onboard-status', ['restaurant' => $restaurant]);
    })->name('onboard.status');

    Route::post('/onboard/fast-track-approve', function () {
        $restaurant = auth()->user()->currentRestaurant();
        if ($restaurant && (auth()->user()->isRestaurantOwner() || auth()->user()->isSuperAdmin())) {
            $restaurant->update(['status' => 'approved']);
            return redirect()->route('owner.dashboard')->with('success', 'Restaurant approved! Welcome to your dashboard.');
        }
        return redirect()->back();
    })->name('onboard.fast-track');
});

// Customer-facing routes (QR scan flow)
Route::prefix('r/{restaurant_slug}')->middleware('restaurant.context')->group(function () {
    // QR Landing - scans table QR
    Route::get('/table/{table}', [CustomerController::class, 'qrLanding'])->name('customer.qr-landing');

    // Digital Menu
    Route::get('/menu', DigitalMenu::class)->name('customer.menu');

    // Cart
    Route::get('/cart', Cart::class)->name('customer.cart');

    // Order Tracking
    Route::get('/order/{order}', OrderTracking::class)->name('customer.order-tracking');

    // Feedback
    Route::get('/feedback/{order}', FeedbackPage::class)->name('customer.feedback');
});

// Kitchen Display System
Route::get('/kitchen/{restaurant_slug}', KitchenDashboard::class)
    ->middleware('restaurant.context')
    ->name('kitchen.dashboard');

// Restaurant Owner Dashboard
Route::prefix('owner')->middleware(['auth', 'restaurant.owner'])->group(function () {
    Route::get('/dashboard', \App\Livewire\Owner\Dashboard::class)->name('owner.dashboard');
    Route::get('/upgrade', \App\Livewire\Owner\Upgrade::class)->name('owner.upgrade');
    Route::get('/menu', \App\Livewire\Owner\MenuManager::class)->name('owner.menu');
    Route::get('/orders', \App\Livewire\Owner\OrderManager::class)->name('owner.orders');
    Route::get('/orders/counter', \App\Livewire\Owner\CounterOrder::class)->name('owner.orders.counter');
    Route::get('/orders/history', \App\Livewire\Owner\OrderHistory::class)->name('owner.orders.history');
    Route::get('/kot', \App\Livewire\Owner\KotManager::class)->name('owner.kot');
    Route::get('/tables', \App\Livewire\Owner\TableManager::class)->name('owner.tables');
    Route::get('/settings', \App\Livewire\Owner\Settings::class)->name('owner.settings');
    Route::get('/staff', \App\Livewire\Owner\StaffManager::class)->name('owner.staff');
    Route::get('/expenses', \App\Livewire\Owner\ExpenseManager::class)->name('owner.expenses');
    Route::get('/reviews', \App\Livewire\Owner\FeedbackManager::class)->name('owner.reviews');
    Route::get('/inventory', \App\Livewire\Owner\InventoryManager::class)
        ->middleware('feature:management.inventory')
        ->name('owner.inventory');
    Route::get('/analytics/sales', \App\Livewire\Owner\Analytics\AdvancedSalesAnalytics::class)
        ->middleware('feature:analytics.sales')
        ->name('owner.analytics.sales');
    Route::get('/marketing/combos', \App\Livewire\Owner\Marketing\ComboManager::class)
        ->middleware('feature:marketing.combo_offers')
        ->name('owner.marketing.combos');
    Route::get('/marketing/coupons', \App\Livewire\Owner\Marketing\CouponManager::class)
        ->middleware('feature:marketing.coupons')
        ->name('owner.marketing.coupons');
    Route::get('/analytics/customers', \App\Livewire\Owner\Analytics\CustomerInsights::class)
        ->middleware('feature:analytics.customers')
        ->name('owner.analytics.customers');
    Route::get('/analytics/peak-hours', \App\Livewire\Owner\Analytics\PeakHourAnalytics::class)
        ->middleware('feature:analytics.peak_hour')
        ->name('owner.analytics.peak_hours');
    Route::get('/analytics/revenue', \App\Livewire\Owner\Analytics\RevenueReports::class)
        ->middleware('feature:analytics.revenue')
        ->name('owner.analytics.revenue');
    Route::get('/analytics/staff', \App\Livewire\Owner\Analytics\StaffEfficiency::class)
        ->middleware('feature:analytics.staff')
        ->name('owner.analytics.staff');
    Route::get('/analytics/most-sold', \App\Livewire\Owner\MostSoldItems::class)
        ->name('owner.analytics.most-sold');
});

// Waiter Dashboard (uses same middleware — role check is inside the middleware)
Route::prefix('waiter')->middleware(['auth', 'restaurant.owner'])->group(function () {
    Route::get('/dashboard', \App\Livewire\Waiter\WaiterDashboard::class)->name('waiter.dashboard');
});

// Custom Super Admin Dashboard Routes
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\EnsureSuperAdmin::class])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');
    Route::get('/restaurants', \App\Livewire\Admin\RestaurantManager::class)->name('admin.restaurants');
    Route::get('/users', \App\Livewire\Admin\UserManager::class)->name('admin.users');
    Route::get('/plans', \App\Livewire\Admin\PlanManager::class)->name('admin.plans');
    Route::get('/features', \App\Livewire\Admin\FeatureManager::class)->name('admin.features');
    Route::get('/orders', \App\Livewire\Admin\OrderManager::class)->name('admin.orders');
    Route::get('/payments', \App\Livewire\Admin\PaymentManager::class)->name('admin.payments');
    Route::get('/customers', \App\Livewire\Admin\CustomerManager::class)->name('admin.customers');
    Route::get('/revenue', \App\Livewire\Admin\RevenueManager::class)->name('admin.revenue');
    Route::get('/settings', \App\Livewire\Admin\SettingsManager::class)->name('admin.settings');
});
