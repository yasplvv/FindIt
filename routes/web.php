<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClaimController as AdminClaimController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/items', [ReportController::class, 'browse'])->name('items.browse');
Route::get('/items/{report}', [ReportController::class, 'show'])->name('items.show');

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Student Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:student')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('student.dashboard');

        // Lost & Found Reporting
        Route::get('/reports/lost/create', [ReportController::class, 'createLost'])->name('reports.lost.create');
        Route::post('/reports/lost', [ReportController::class, 'storeLost'])->name('reports.lost.store');
        Route::get('/reports/found/create', [ReportController::class, 'createFound'])->name('reports.found.create');
        Route::post('/reports/found', [ReportController::class, 'storeFound'])->name('reports.found.store');

        // My Reports
        Route::get('/my-reports', [ReportController::class, 'myReports'])->name('reports.my');
        Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
        Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
        Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

        // Claims
        Route::get('/items/{report}/claim', [ClaimController::class, 'create'])->name('claims.create');
        Route::post('/items/{report}/claim', [ClaimController::class, 'store'])->name('claims.store');
        Route::get('/my-claims', [ClaimController::class, 'myClaims'])->name('claims.my');

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

        // Student Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // User Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Report Management
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
        Route::get('/reports/{report}/edit', [AdminReportController::class, 'edit'])->name('reports.edit');
        Route::put('/reports/{report}', [AdminReportController::class, 'update'])->name('reports.update');
        Route::patch('/reports/{report}/approve', [AdminReportController::class, 'approve'])->name('reports.approve');
        Route::patch('/reports/{report}/reject', [AdminReportController::class, 'reject'])->name('reports.reject');
        Route::patch('/reports/{report}/return', [AdminReportController::class, 'markReturned'])->name('reports.return');
        Route::patch('/reports/{report}/archive', [AdminReportController::class, 'archive'])->name('reports.archive');

        // Claim Management
        Route::get('/claims', [AdminClaimController::class, 'index'])->name('claims.index');
        Route::get('/claims/{claim}', [AdminClaimController::class, 'show'])->name('claims.show');
        Route::patch('/claims/{claim}/approve', [AdminClaimController::class, 'approve'])->name('claims.approve');
        Route::patch('/claims/{claim}/reject', [AdminClaimController::class, 'reject'])->name('claims.reject');
        Route::patch('/claims/{claim}/note', [AdminClaimController::class, 'updateNote'])->name('claims.note');

        // Category Management
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

        // Admin Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
