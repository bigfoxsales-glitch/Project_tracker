<?php

use App\Domain\Branches\Http\Controllers\BranchSwitchController;
use App\Domain\DailyUpdates\Http\Controllers\DailyUpdateController;
use App\Domain\Dashboard\Http\Controllers\DashboardController;
use App\Domain\Expenses\Http\Controllers\ExpenseController;
use App\Domain\Projects\Http\Controllers\ProjectController;
use App\Domain\Reports\Http\Controllers\ReportController;
use App\Domain\Settings\Http\Controllers\SettingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('projects', ProjectController::class);
    Route::get('/daily-updates', [DailyUpdateController::class, 'index'])->name('daily-updates.index');
    Route::get('/projects/{project}/daily-updates/create', [DailyUpdateController::class, 'create'])->name('daily-updates.create');
    Route::post('/projects/{project}/daily-updates', [DailyUpdateController::class, 'store'])->name('daily-updates.store');
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::post('/expenses/{expense}/approve', [ExpenseController::class, 'approve'])->name('expenses.approve');
    Route::post('/expenses/{expense}/reject', [ExpenseController::class, 'reject'])->name('expenses.reject');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/branches/switch', BranchSwitchController::class)->name('branches.switch');
});
