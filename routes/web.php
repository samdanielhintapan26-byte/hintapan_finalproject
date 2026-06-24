<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/picture', [ProfileController::class, 'updatePicture'])->name('profile.picture');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/staff', [AdminController::class, 'staffIndex'])->name('staffs');
    Route::post('/staff', [AdminController::class, 'storeStaff'])->name('staffs.store');
    Route::get('/staff/template', [AdminController::class, 'downloadStaffTemplate'])->name('staffs.template');
    Route::post('/staff/import', [AdminController::class, 'importStaff'])->name('staffs.import');
    Route::get('/products', [AdminController::class, 'productsIndex'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/reports', [AdminController::class, 'reportIndex'])->name('reports');
});

Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [StaffController::class, 'index'])->name('dashboard');
    Route::get('/orders', [StaffController::class, 'ordersIndex'])->name('orders');
    Route::post('/orders/{order}/status', [StaffController::class, 'updateStatus'])->name('orders.status');
    Route::get('/transactions', [StaffController::class, 'transactionsIndex'])->name('transactions');
    Route::get('/products', [StaffController::class, 'productsIndex'])->name('products');
    Route::get('/refill', [StaffController::class, 'refillForm'])->name('refill');
    Route::post('/refill', [StaffController::class, 'storeRefill'])->name('refill.store');
});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerController::class, 'index'])->name('dashboard');
    Route::get('/products', [CustomerController::class, 'productsIndex'])->name('products');
    Route::get('/orders', [CustomerController::class, 'ordersIndex'])->name('orders');
    Route::post('/orders/{order}/received', [CustomerController::class, 'markReceived'])->name('orders.received');
    Route::get('/transactions', [CustomerController::class, 'transactionsIndex'])->name('transactions');
    Route::get('/products/{product}/order', [CustomerController::class, 'orderForm'])->name('order.form');
    Route::post('/products/{product}/order', [CustomerController::class, 'storeOrder'])->name('order.store');
    Route::get('/products/{product}/refill', [CustomerController::class, 'refillForm'])->name('refill.form');
    Route::post('/products/{product}/refill', [CustomerController::class, 'storeRefill'])->name('refill.store');
});
