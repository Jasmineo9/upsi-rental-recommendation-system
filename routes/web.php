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
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // 3. Student 
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/listings/{listing}', [StudentController::class, 'show'])->name('listings.show');
        Route::get('/favorites', [StudentController::class, 'favorites'])->name('favorites');
        Route::post('/favorites/{listing}', [StudentController::class, 'toggleFavorite'])->name('favorites.toggle');
        Route::get('/preferences', [StudentController::class, 'preferences'])->name('preferences');
        Route::post('/preferences', [StudentController::class, 'savePreferences'])->name('preferences.save');
    });

    //4. landlord
    Route::prefix('landlord')->name('landlord.')->group(function () {
        Route::get('/dashboard', [LandlordController::class, 'dashboard'])->name('dashboard');
        Route::get('/listings/create', [LandlordController::class, 'create'])->name('listings.create');
        Route::post('/listings', [LandlordController::class, 'store'])->name('listings.store');
        Route::get('/listings/{listing}/show', [LandlordController::class, 'show'])->name('listings.show');
        Route::get('/listings/{listing}/edit', [LandlordController::class, 'edit'])->name('listings.edit');
        Route::put('/listings/{listing}', [LandlordController::class, 'update'])->name('listings.update');
        Route::delete('/listings/{listing}', [LandlordController::class, 'destroy'])->name('listings.destroy');
    });

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    //5. admin
    Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

        // 2. Dashboard & Analytics Export
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard/export', [AdminController::class, 'exportAnalytics'])->name('dashboard.export');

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
        Route::patch('/users/{user}/status', [AdminController::class, 'updateStatus'])->name('users.status');
    
        // Combined Inspections & Pending Approvals (UPSI Housing two-column layout)
        Route::get('/inspections', [AdminController::class, 'inspections'])->name('inspections');

        // Dedicated Inspection Details page (with photo, landlord info & form)
        Route::get('/inspections/{listing}', [AdminController::class, 'inspectionShow'])->name('inspections.show');
        Route::post('/inspections/{listing}', [AdminController::class, 'inspectionStore'])->name('inspections.store');

        // Approval Records page (Approved / Rejected history)
        Route::get('/approval-records', [AdminController::class, 'approvalRecords'])->name('approvals.records');
    });

});
