<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LandlordController;
use App\Http\Controllers\AdminController;

//first enter to welocome page
Route::get('/', function () { return view('welcome');})->name('welcome');

// 1. login register and logout page
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// the pages enter after login
Route::middleware(['auth'])->group(function () {

    // 2. Profile & Notifications page
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // 3. Student 
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/favorites', [StudentController::class, 'favorites'])->name('favorites');
        Route::post('/favorites/{property}', [StudentController::class, 'toggleFavorite'])->name('favorites.toggle');
        Route::get('/preferences', [StudentController::class, 'preferences'])->name('preferences');
        Route::post('/preferences', [StudentController::class, 'savePreferences'])->name('preferences.save');
    });

    //4. landlord
    Route::prefix('landlord')->name('landlord.')->group(function () {
        Route::get('/dashboard', [LandlordController::class, 'dashboard'])->name('dashboard');
        Route::get('/properties/create', [LandlordController::class, 'create'])->name('properties.create');
        Route::post('/properties', [LandlordController::class, 'store'])->name('properties.store');
        Route::get('/properties/{property}', [LandlordController::class, 'show'])->name('properties.show');
        Route::get('/properties/{property}/edit', [LandlordController::class, 'edit'])->name('properties.edit');
        Route::put('/properties/{property}', [LandlordController::class, 'update'])->name('properties.update');
    });

    //5. admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/pending-listings', [AdminController::class, 'pendingListings'])->name('pending');
        Route::post('/properties/{property}/approve', [AdminController::class, 'approve'])->name('approve');
        Route::post('/properties/{property}/reject', [AdminController::class, 'reject'])->name('reject');
        Route::get('/inspections', [AdminController::class, 'inspections'])->name('inspections');
        Route::post('/inspections', [AdminController::class, 'storeInspection'])->name('inspections.store');
        Route::get('/approval-records', [AdminController::class, 'approvalRecords'])->name('records');
        Route::get('/users', [AdminController::class, 'usersList'])->name('users');
    });

    Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
        // 2. Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // 1. Admin Profile
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');

        // 3. Pending Listings & Approval
        Route::get('/listings/pending', [AdminController::class, 'pendingListings'])->name('listings.pending');
        Route::post('/listings/{listing}/approve', [AdminController::class, 'approveListing'])->name('listings.approve');

        // 4. Inspections
        Route::get('/listings/{listing}/inspection', [AdminController::class, 'createInspection'])->name('inspections.create');
        Route::post('/listings/{listing}/inspection', [AdminController::class, 'storeInspection'])->name('inspections.store');
        Route::get('/listings/{listing}/inspection/view', [AdminController::class, 'showInspection'])->name('inspections.show');

        // 5. User Profiles
        Route::get('/users', [AdminController::class, 'userProfiles'])->name('users');
    });
});
