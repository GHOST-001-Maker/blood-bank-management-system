<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Donor;
use App\Http\Controllers\Receiver;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeControlller;

// Home
Route::get('/',[HomeControlller::class, 'index'])->name('home');
Route::get('/items/{id}',[HomeControlller::class, 'show'])->name('items.show');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/toggle-status', [Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Blood Requests
    Route::get('/requests', [Admin\BloodRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{bloodRequest}', [Admin\BloodRequestController::class, 'show'])->name('requests.show');
    Route::patch('/requests/{bloodRequest}/approve', [Admin\BloodRequestController::class, 'approve'])->name('requests.approve');
    Route::patch('/requests/{bloodRequest}/fulfill', [Admin\BloodRequestController::class, 'fulfill'])->name('requests.fulfill');
    Route::patch('/requests/{bloodRequest}/reject', [Admin\BloodRequestController::class, 'reject'])->name('requests.reject');

    // Inventory
    Route::get('/inventory', [Admin\InventoryController::class, 'index'])->name('inventory.index');
    Route::patch('/inventory/{inventory}', [Admin\InventoryController::class, 'update'])->name('inventory.update');
    Route::post('/inventory/{inventory}/add', [Admin\InventoryController::class, 'addUnits'])->name('inventory.add');
});

// Donor routes
Route::prefix('donor')->name('donor.')->middleware(['auth', 'role:donor'])->group(function () {
    Route::get('/dashboard', [Donor\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [Donor\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [Donor\ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/donation', [Donor\ProfileController::class, 'updateLastDonation'])->name('profile.donation');
});

// Receiver routes
Route::prefix('receiver')->name('receiver.')->middleware(['auth', 'role:receiver'])->group(function () {
    Route::get('/dashboard', [Receiver\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/request', [Receiver\BloodRequestController::class, 'create'])->name('request.create');
    Route::post('/request', [Receiver\BloodRequestController::class, 'store'])->name('request.store');
    Route::get('/requests', [Receiver\BloodRequestController::class, 'index'])->name('requests');
    Route::delete('/requests/{bloodRequest}', [Receiver\BloodRequestController::class, 'destroy'])->name('request.destroy');
});

//bcrypt 123456789
Route::get('/shittu', function () {
    return view('helo');
});
