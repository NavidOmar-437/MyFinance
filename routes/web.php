<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\SavingStreakController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AppNotificationController;
use App\Http\Controllers\SettingsController;

Route::get('/', function (Request $request) {
    return $request->user() !== null
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/onboarding', [AuthController::class, 'onboarding'])->name('onboarding');
    Route::post('/onboarding', [AuthController::class, 'completeOnboarding']);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/saving-streak', [SavingStreakController::class, 'index'])->name('saving-streak');
    Route::resource('transactions', TransactionController::class)->except(['show']);
    Route::resource('accounts', AccountController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('budgets', BudgetController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('saving-goals', SavingsGoalController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['saving-goals' => 'savingGoal']);
    Route::post('/saving-goals/{savingGoal}/contribute', [SavingsGoalController::class, 'contribute'])->name('saving-goals.contribute');
    Route::resource('subscriptions', SubscriptionController::class)->only(['index','store','update','destroy']);
    Route::get('/debts-bills', [DebtController::class, 'index'])->name('debts-bills.index');
    Route::post('/debts', [DebtController::class, 'store'])->name('debts.store');
    Route::patch('/debts/{debt}', [DebtController::class, 'update'])->name('debts.update');
    Route::delete('/debts/{debt}', [DebtController::class, 'destroy'])->name('debts.destroy');
    Route::post('/debts/{debt}/pay', [DebtController::class, 'pay'])->name('debts.pay');
    Route::post('/bills', [DebtController::class, 'storeBill'])->name('bills.store');
    Route::patch('/bills/{bill}', [DebtController::class, 'updateBill'])->name('bills.update');
    Route::delete('/bills/{bill}', [DebtController::class, 'destroyBill'])->name('bills.destroy');
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::post('/assets', [AssetController::class, 'storeAsset'])->name('assets.store');
    Route::patch('/assets/{asset}', [AssetController::class, 'updateAsset'])->name('assets.update');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroyAsset'])->name('assets.destroy');
    Route::post('/liabilities', [AssetController::class, 'storeLiability'])->name('liabilities.store');
    Route::patch('/liabilities/{liability}', [AssetController::class, 'updateLiability'])->name('liabilities.update');
    Route::delete('/liabilities/{liability}', [AssetController::class, 'destroyLiability'])->name('liabilities.destroy');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/reports/xlsx', [ReportController::class, 'xlsx'])->name('reports.xlsx');
    Route::get('/notifications', [AppNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [AppNotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [AppNotificationController::class, 'read'])->name('notifications.read');
    Route::delete('/notifications/{notification}', [AppNotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
