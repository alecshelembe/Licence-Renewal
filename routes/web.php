<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomesiteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LicenseHistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StandardBankController; // ✅ Corrected

// [your routes here... no changes needed below]


// Route for homepage (Dashboard)
Route::get('/', [DirectorController::class, 'homesite'])->name('home');

// Route for login form
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Route to handle login submission
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// Route for registration form
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');

// Route to handle registration and redirect to dashboard
Route::post('/register', [RegisterController::class, 'create'])->name('register.submit');

// Route for dashboard view
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route for renewing license disk
Route::get('/renew-license', [LicenseController::class, 'index'])->name('renew_license');

// Route to handle license renewal form submission
Route::post('/renew-license', [LicenseController::class, 'store'])->name('renew_license.store');

// Route to complete the license renewal process
Route::get('/renew-license/complete', [LicenseController::class, 'completeRenewal'])->name('renew_license.complete');

// Route for license history
Route::get('/history', [DashboardController::class, 'licenseHistory'])->name('history');

// Route for user profile (View Profile)
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');

// Route for editing user profile
Route::get('/edit-profile', [ProfileController::class, 'edit'])->name('edit');

// Route to handle profile update (POST request)
Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update.submit');

// Route to handle user logout
Route::get('/logout', [DashboardController::class, 'logout'])->name('logout');

// Route for support page
Route::get('/support', [SupportController::class, 'showSupportForm'])->name('support');

// Route to handle support form submission
Route::post('/support', [SupportController::class, 'handleSupportSubmission'])->name('support.submit');

// Route for forgot password form
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');

// Route to handle password reset link submission
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Route to track orders
Route::get('/track-order', [OrderController::class, 'trackOrder'])->name('track.order');

// Route for the payment page
Route::get('/payment', [PaymentController::class, 'showPaymentPage'])->name('payment.page');

// Route to handle the payment processing
Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');

// Route for successful payment
Route::get('/payment/success', [PaymentController::class, 'showSuccessPage'])->name('payment.success');

// Route for failed payment
Route::get('/payment/failure', [PaymentController::class, 'showFailurePage'])->name('payment.failure');

// Route for delivery method selection
Route::get('/delivery-method', [OrderController::class, 'showDeliveryMethod'])->name('delivery.method');

// Route to handle delivery location selection
Route::post('/delivery-method/submit', [OrderController::class, 'handleDeliveryMethod'])->name('delivery.method.submit');

// ✅ Route to call Standard Bank API token
Route::get('/get-token', [StandardBankController::class, 'getAccessToken'])->name('standardbank.token');
