<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ChurchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FirstTimerController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RetentionController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SixWeekController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Super Admin only
    Route::middleware('role:superadmin')->group(function () {
        Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
        Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');

        Route::get('/churches', [ChurchController::class, 'index'])->name('churches.index');
        Route::post('/churches', [ChurchController::class, 'store'])->name('churches.store');

        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/retention', [RetentionController::class, 'index'])->name('retention.index');
        Route::get('/search', [AnalyticsController::class, 'search'])->name('search.index');
        Route::post('/search', [AnalyticsController::class, 'runSearch'])->name('search.run');
        Route::get('/zones', [GroupController::class, 'zones'])->name('zones.index');

        // KPI dashboard (aggregate, cross-church view) is Super Admin only
        Route::get('/kpi', [KpiController::class, 'index'])->name('kpi.index');
    });

    // Church only: churches still SUBMIT their own day-1/weekly/FS numbers (this feeds
    // the Super Admin's aggregate dashboard above) — but they don't see that dashboard.
    Route::middleware('role:church')->group(function () {
        Route::get('/kpi/report', [KpiController::class, 'report'])->name('kpi.report');
        Route::post('/kpi/{church}/weekly', [KpiController::class, 'saveWeekly'])->name('kpi.weekly');

        Route::get('/first-timers/create', [FirstTimerController::class, 'create'])->name('first-timers.create');
        Route::post('/first-timers', [FirstTimerController::class, 'store'])->name('first-timers.store');
    });

    // Super Admin + Church + Officer: everyone can VIEW 6-week tracking (read-only for
    // superadmin/church, editable for officer — enforced inside SixWeekController).
    Route::middleware('role:superadmin,church,officer')->group(function () {
        Route::get('/first-timers', [FirstTimerController::class, 'index'])->name('first-timers.index');

        Route::get('/six-week', [SixWeekController::class, 'index'])->name('six-week.index');
        Route::get('/six-week/{firstTimer}/{week}', [SixWeekController::class, 'show'])->name('six-week.show');

        Route::get('/officers', [OfficerController::class, 'index'])->name('officers.index');
        Route::post('/officers', [OfficerController::class, 'store'])->name('officers.store');

        Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
        Route::get('/inbox/{church}', [InboxController::class, 'show'])->name('inbox.show');
        Route::post('/inbox/{church}/send', [InboxController::class, 'send'])->name('inbox.send');
    });

    // Follow-Up Officer only: the officer is the only role that submits 6-week tracking data.
    Route::middleware('role:officer')->group(function () {
        Route::post('/six-week/{firstTimer}/{week}', [SixWeekController::class, 'save'])->name('six-week.save');

        Route::get('/follow-up', [FollowUpController::class, 'index'])->name('follow-up.index');
        Route::get('/follow-up/{firstTimer}', [FollowUpController::class, 'show'])->name('follow-up.show');
        Route::post('/follow-up/{firstTimer}/visit', [FollowUpController::class, 'storeVisit'])->name('follow-up.visit');
    });

    // All authenticated roles
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.notifications');
});