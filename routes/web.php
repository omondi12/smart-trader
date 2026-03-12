<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminPlanController;
use App\Http\Controllers\Admin\AdminSubscriptionController;
use App\Http\Controllers\Admin\AdminAnalysisController;

// ─── Public ──────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

// ─── Auth ────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Authenticated Users ──────────────────────────────────
Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/dashboard',           [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analyze',             [AnalysisController::class, 'create'])->name('analysis.create');
    Route::post('/analyze',            [AnalysisController::class, 'store'])->name('analysis.store');
    Route::get('/analyses',            [AnalysisController::class, 'index'])->name('analysis.index');
    Route::get('/analyses/{analysis}', [AnalysisController::class, 'show'])->name('analysis.show');
    Route::get('/journal',             [JournalController::class, 'index'])->name('journal.index');
    Route::get('/journal/create',      [JournalController::class, 'create'])->name('journal.create');
    Route::post('/journal',            [JournalController::class, 'store'])->name('journal.store');
    Route::get('/journal/{id}',        [JournalController::class, 'show'])->name('journal.show');
    Route::delete('/journal/{id}',     [JournalController::class, 'destroy'])->name('journal.destroy');
    Route::get('/pricing',             [SubscriptionController::class, 'index'])->name('pricing');
    Route::get('/profile',                 [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/info',          [App\Http\Controllers\ProfileController::class, 'updateInfo'])->name('profile.info');
    Route::post('/profile/password',      [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar',        [App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::get('/calculator',             [App\Http\Controllers\PositionCalculatorController::class, 'index'])->name('calculator');
    Route::post('/calculator/calculate',  [App\Http\Controllers\PositionCalculatorController::class, 'calculate'])->name('calculator.calculate');
});


// ─── Payments ─────────────────────────────────────────────
Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/upgrade/{plan}',            [App\Http\Controllers\PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payments/mpesa/initiate',  [App\Http\Controllers\PaymentController::class, 'mpesaInitiate'])->name('payment.mpesa.initiate');
    Route::get('/payments/mpesa/status',     [App\Http\Controllers\PaymentController::class, 'mpesaStatus'])->name('payment.mpesa.status');
    Route::get('/payments/paypal/success',   [App\Http\Controllers\PaymentController::class, 'paypalSuccess'])->name('payment.paypal.success');
    Route::get('/payments/paypal/cancel',    [App\Http\Controllers\PaymentController::class, 'paypalCancel'])->name('payment.paypal.cancel');
    Route::post('/payments/paypal/initiate', [App\Http\Controllers\PaymentController::class, 'paypalInitiate'])->name('payment.paypal.initiate');
});

// M-Pesa callback — no auth (Safaricom posts here)
Route::post('/payments/mpesa/callback', [App\Http\Controllers\PaymentController::class, 'mpesaCallback'])->name('payment.mpesa.callback');

// ─── Admin ────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',        [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', AdminUserController::class);
    Route::resource('plans', AdminPlanController::class);

    // Subscriptions — explicit routes so /create is never swallowed by /{id}
    Route::get('subscriptions',              [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('subscriptions/create',       [AdminSubscriptionController::class, 'create'])->name('subscriptions.create');
    Route::post('subscriptions',             [AdminSubscriptionController::class, 'store'])->name('subscriptions.store');
    Route::get('subscriptions/{id}',         [AdminSubscriptionController::class, 'show'])->name('subscriptions.show');
    Route::get('subscriptions/{id}/edit',    [AdminSubscriptionController::class, 'edit'])->name('subscriptions.edit');
    Route::put('subscriptions/{id}',         [AdminSubscriptionController::class, 'update'])->name('subscriptions.update');

    Route::get('analyses',     [AdminAnalysisController::class, 'index'])->name('analyses.index');
    Route::get('analyses/{id}',[AdminAnalysisController::class, 'show'])->name('analyses.show');
});
