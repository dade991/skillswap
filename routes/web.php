<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SwapController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\AdminController;

// ==========================================
// PUBLIC ROUTES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');

// ==========================================
// AUTH ROUTES (Breeze handles these)
// ==========================================
require __DIR__.'/auth.php';

// ==========================================
// AUTHENTICATED ROUTES
// ==========================================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ----------------------------------------
    // PROFILE ROUTES
    // ----------------------------------------
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/skills', [ProfileController::class, 'updateSkills'])->name('profile.skills');
    Route::post('/profile/save/{id}', [ProfileController::class, 'saveProfile'])->name('profile.save');
    Route::get('/profile/saved', [ProfileController::class, 'savedProfiles'])->name('profile.saved');
    Route::delete('/profile/delete', [ProfileController::class, 'deleteAccount'])->name('profile.delete');

    // ----------------------------------------
    // SWAP ROUTES
    // ----------------------------------------
    Route::get('/swaps', [SwapController::class, 'index'])->name('swaps.index');
    Route::get('/swaps/create/{user}', [SwapController::class, 'create'])->name('swaps.create');
    Route::post('/swaps/store', [SwapController::class, 'store'])->name('swaps.store');
    Route::get('/swaps/{swapRequest}', [SwapController::class, 'show'])->name('swaps.show');
    Route::post('/swaps/{swapRequest}/respond', [SwapController::class, 'respond'])->name('swaps.respond');
    Route::post('/swaps/{swapRequest}/complete', [SwapController::class, 'complete'])->name('swaps.complete');
    Route::post('/swaps/{swapRequest}/cancel', [SwapController::class, 'cancel'])->name('swaps.cancel');
    Route::post('/swaps/{swapRequest}/dispute', [SwapController::class, 'dispute'])->name('swaps.dispute');

    // ----------------------------------------
    // SESSION ROUTES
    // ----------------------------------------
    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create/{swapRequest}', [SessionController::class, 'create'])->name('sessions.create');
    Route::post('/sessions/store/{swapRequest}', [SessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{session}/complete', [SessionController::class, 'complete'])->name('sessions.complete');
    Route::post('/sessions/{session}/cancel', [SessionController::class, 'cancel'])->name('sessions.cancel');
    Route::post('/sessions/{session}/reschedule', [SessionController::class, 'reschedule'])->name('sessions.reschedule');

    // ----------------------------------------
    // REVIEW ROUTES
    // ----------------------------------------
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/create/{swapRequest}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews/store/{swapRequest}', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/reviews/{review}/report', [ReviewController::class, 'report'])->name('reviews.report');
    Route::post('/reviews/{review}/helpful', [ReviewController::class, 'markHelpful'])->name('reviews.helpful');

    // ----------------------------------------
    // MESSAGE ROUTES
    // ----------------------------------------
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}/send', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/{message}/react', [MessageController::class, 'react'])->name('messages.react');
    Route::put('/messages/{message}/edit', [MessageController::class, 'edit'])->name('messages.edit');
    Route::delete('/messages/{message}/delete', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::post('/messages/{conversation}/archive', [MessageController::class, 'archive'])->name('messages.archive');

    // ----------------------------------------
    // NOTIFICATION ROUTES
    // ----------------------------------------
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{id}/delete', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications/clear-all', [NotificationController::class, 'destroyAll'])->name('notifications.clearAll');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.count');
    Route::get('/notifications/latest', [NotificationController::class, 'latest'])->name('notifications.latest');
});

// ==========================================
// ADMIN ROUTES
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/ban', [AdminController::class, 'banUser'])->name('users.ban');
    Route::post('/users/{user}/unban', [AdminController::class, 'unbanUser'])->name('users.unban');
    Route::post('/users/{user}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('reports.resolve');
    Route::get('/swaps', [AdminController::class, 'swaps'])->name('swaps');
    Route::get('/skills', [AdminController::class, 'skills'])->name('skills');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::post('/notifications/send', [AdminController::class, 'sendSystemNotification'])->name('notifications.send');
});