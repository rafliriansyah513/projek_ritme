<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FocusSessionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\DigitalUsageController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\DailyReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/sync-metrics', [DashboardController::class, 'syncMetrics'])->name('dashboard.sync-metrics');
    Route::post('/recommendations/{recommendationId}/status', [DashboardController::class, 'updateRecommendationStatus'])
        ->name('recommendations.status');
    Route::post('/recommendations/{recommendationId}/feedback', [DashboardController::class, 'storeRecommendationFeedback'])
        ->name('recommendations.feedback');

    // Notifications
    Route::post('/notifications/{notificationId}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notificationId}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Daily Planner (/planner)
    Route::get('/planner', [ActivityController::class, 'index'])->name('planner.index');
    Route::post('/planner', [ActivityController::class, 'store'])->name('planner.store');
    Route::put('/planner/{activityId}', [ActivityController::class, 'update'])->name('planner.update');
    Route::patch('/planner/{activityId}/status', [ActivityController::class, 'updateStatus'])->name('planner.status');
    Route::delete('/planner/{activityId}', [ActivityController::class, 'destroy'])->name('planner.destroy');

    // Focus Timer & Distraction Log (/timer)
    Route::get('/timer', [FocusSessionController::class, 'index'])->name('timer.index');
    Route::post('/timer/start', [FocusSessionController::class, 'start'])->name('timer.start');
    Route::post('/timer/{sessionId}/pause', [FocusSessionController::class, 'pause'])->name('timer.pause');
    Route::post('/timer/{sessionId}/resume', [FocusSessionController::class, 'resume'])->name('timer.resume');
    Route::post('/timer/{sessionId}/finish', [FocusSessionController::class, 'finish'])->name('timer.finish');
    Route::post('/timer/{sessionId}/distractions', [FocusSessionController::class, 'logDistraction'])->name('timer.distractions');
    Route::delete('/timer/{sessionId}', [FocusSessionController::class, 'deleteSession'])->name('timer.sessions.delete');
    Route::delete('/timer/distractions/{distractionId}', [FocusSessionController::class, 'deleteDistraction'])->name('timer.distractions.delete');

    Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin.index');
    Route::post('/checkin', [CheckinController::class, 'store'])->name('checkin.store');
    Route::delete('/checkin/{checkin_id}', [CheckinController::class, 'destroy'])->name('checkin.destroy');
    Route::get('/digital-habits', [DigitalUsageController::class, 'index'])->name('digital.index');
    Route::post('/digital-habits', [DigitalUsageController::class, 'store'])->name('digital.store');
    Route::delete('/digital-habits/{usage_id}', [DigitalUsageController::class, 'destroy'])->name('digital.destroy');
    Route::get('/advisor', [AdvisorController::class, 'index'])->name('advisor.index');
    Route::post('/advisor/generate', [AdvisorController::class, 'generate'])->name('advisor.generate');
    Route::patch('/advisor/{recommendation_id}/status', [AdvisorController::class, 'status'])->name('advisor.status');
    Route::post('/advisor/{recommendation_id}/feedback', [AdvisorController::class, 'feedback'])->name('advisor.feedback');
    Route::get('/reviews', [DailyReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews', [DailyReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{reviewId}', [DailyReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/settings', [ProfileController::class, 'index'])->name('settings.index');
    Route::put('/settings', [ProfileController::class, 'update'])->name('settings.update');
    Route::post('/settings/profile-photo', [ProfileController::class, 'updateAvatar'])->name('settings.avatar');
    Route::delete('/settings/profile-photo', [ProfileController::class, 'deleteAvatar'])->name('settings.avatar.delete');
});

Route::middleware(['auth', EnsureUserIsActive::class, EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user_id}/status', [AdminController::class, 'updateUserStatus'])->name('users.status');
    Route::patch('/users/{user_id}/occupation', [AdminController::class, 'updateUserOccupation'])->name('users.occupation');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/occupations', [AdminController::class, 'occupations'])->name('occupations');
    Route::post('/occupations', [AdminController::class, 'storeOccupation'])->name('occupations.store');
    Route::put('/occupations/{occupation_option_id}', [AdminController::class, 'updateOccupation'])->name('occupations.update');
    Route::post('/categories/initialize', [AdminController::class, 'initializeCategories'])->name('categories.initialize');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category_id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category_id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications', [AdminController::class, 'sendNotification'])->name('notifications.store');
    Route::delete('/notifications/history/{historyId}', [AdminController::class, 'deleteNotificationHistory'])->name('notifications.history.delete');
    Route::get('/ai-monitor', [AdminController::class, 'aiMonitor'])->name('ai-monitor');
    Route::delete('/ai-monitor/{recommendationId}', [AdminController::class, 'deleteAiRecommendation'])->name('ai-monitor.delete');
    Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');
});
