<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\RoomController as StudentRoomController;
use App\Http\Controllers\Student\BookingController as StudentBookingController;
use App\Http\Controllers\Student\NotificationController as StudentNotificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\BlockController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;

// Public routes - Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Authentication routes
Route::get('/login', [LoginController::class, 'showStudentLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'studentLogin']);

Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'adminLogin']);

Route::get('/register', [LoginController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [LoginController::class, 'register']);

Route::get('/password/reset', [LoginController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/password/email', [LoginController::class, 'sendResetLinkEmail'])->name('password.email');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Student routes
Route::middleware(['auth', \App\Http\Middleware\StudentMiddleware::class])->prefix('student')->name('student.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    // Available rooms
    Route::get('/rooms/available', [StudentRoomController::class, 'available'])->name('rooms.available');
    Route::get('/rooms/{room}', [StudentRoomController::class, 'show'])->name('rooms.show');

    // Bookings
    Route::post('/rooms/{room}/book', [StudentBookingController::class, 'book'])->name('rooms.book');
    Route::get('/bookings', [StudentBookingController::class, 'index'])->name('bookings');
    Route::get('/bookings/{booking}/confirmation', [StudentBookingController::class, 'confirmation'])->name('booking.confirmation');
    Route::post('/bookings/{booking}/cancel', [StudentBookingController::class, 'cancel'])->name('booking.cancel');

    // Profile routes
    Route::get('/profile', [StudentDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/avatar', [StudentDashboardController::class, 'uploadAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [StudentDashboardController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::delete('/{id}/delete', [StudentNotificationController::class, 'delete'])->name('delete');

    
    // STUDENT NOTIFICATION ROUTES
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::post('/bulk-delete', [StudentNotificationController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/', [StudentNotificationController::class, 'index'])->name('index');
        Route::get('/{id}', [StudentNotificationController::class, 'show'])->name('show');
        Route::get('/{id}/mark-read', [StudentNotificationController::class, 'markAsRead'])->name('mark-read');
        Route::get('/mark-all-read', [StudentNotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::get('/unread/count', [StudentNotificationController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/recent', [StudentNotificationController::class, 'getRecent'])->name('recent');
        Route::delete('/{id}', [StudentNotificationController::class, 'delete'])->name('delete');
    });
});

// Admin routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Room management
    Route::resource('rooms', AdminRoomController::class);
    Route::post('/rooms/bulk-create', [AdminRoomController::class, 'bulkCreate'])->name('rooms.bulk-create');
    Route::post('/rooms/bulk-update-furniture', [AdminRoomController::class, 'bulkUpdateFurniture'])->name('rooms.bulk-update-furniture');
    Route::get('/rooms/export', [AdminRoomController::class, 'export'])->name('rooms.export');
    Route::get('/rooms/{room}/duplicate', [AdminRoomController::class, 'duplicate'])->name('rooms.duplicate');
    Route::post('/rooms/{room}/toggle-furniture', [AdminRoomController::class, 'toggleFurniture'])->name('rooms.toggle-furniture');

    // Booking management
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::post('/bookings/bulk-approve', [AdminBookingController::class, 'bulkApprove'])->name('bookings.bulk-approve');
    Route::post('/bookings/bulk-reject', [AdminBookingController::class, 'bulkReject'])->name('bookings.bulk-reject');
    Route::get('/bookings/export', [AdminBookingController::class, 'export'])->name('bookings.export');

    // Student management
    Route::resource('students', AdminStudentController::class);
    Route::get('/students/export', [AdminStudentController::class, 'export'])->name('students.export');
    Route::post('/students/bulk-delete', [AdminStudentController::class, 'bulkDelete'])->name('students.bulk-delete');

    // Block management
    Route::resource('blocks', BlockController::class);
    Route::patch('/blocks/{block}/status', [BlockController::class, 'updateStatus'])->name('blocks.status');
    Route::post('/blocks/order/update', [BlockController::class, 'updateOrder'])->name('blocks.order');
    Route::post('/blocks/{block}/generate-rooms', [BlockController::class, 'generateRooms'])->name('blocks.generate-rooms');

    // ADMIN NOTIFICATION ROUTES
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::post('/bulk-delete', [AdminNotificationController::class, 'bulkDelete'])->name('bulk-delete');
        Route::post('/bulk-mark-read', [AdminNotificationController::class, 'bulkMarkRead'])->name('bulk-mark-read');
        Route::get('/', [AdminNotificationController::class, 'index'])->name('index');
        Route::get('/create', [AdminNotificationController::class, 'create'])->name('create');
        Route::post('/', [AdminNotificationController::class, 'store'])->name('store');
        Route::get('/{id}', [AdminNotificationController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminNotificationController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminNotificationController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminNotificationController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/toggle-status', [AdminNotificationController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/duplicate', [AdminNotificationController::class, 'duplicate'])->name('duplicate');
        Route::get('/{id}/send-test', [AdminNotificationController::class, 'sendTest'])->name('send-test');
        Route::get('/statistics', [AdminNotificationController::class, 'statistics'])->name('statistics');
        Route::get('/recent', [AdminNotificationController::class, 'getRecent'])->name('recent');
    });

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/reset-rooms', [SettingsController::class, 'resetRoomCapacities'])->name('settings.reset.rooms');
    Route::post('/settings/clear-bookings', [SettingsController::class, 'clearAllBookings'])->name('settings.clear.bookings');
    Route::post('/settings/reset-furniture', [SettingsController::class, 'resetFurnitureDefaults'])->name('settings.reset.furniture');

    // Settings export/import
    Route::get('/settings/export', [SettingsController::class, 'export'])->name('settings.export');
    Route::post('/settings/import', [SettingsController::class, 'import'])->name('settings.import');
    Route::get('/settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clear-cache');
    Route::get('/settings/run-migrations', [SettingsController::class, 'runMigrations'])->name('settings.run-migrations');
    Route::post('/settings/toggle-maintenance', [SettingsController::class, 'toggleMaintenance'])->name('settings.toggle-maintenance');

    // Charts
    Route::get('/charts', function () {
        return view('charts-chartjs');
    })->name('charts');
});

// Fallback route for unauthorized access
Route::get('/unauthorized', function () {
    return view('errors.unauthorized');
})->name('unauthorized');
