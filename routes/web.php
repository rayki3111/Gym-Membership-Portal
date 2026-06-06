<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MembershipPlanController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\Admin\TrainerAssignmentController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Member\MemberDashboardController;
use App\Http\Controllers\Member\GetStartedController;
use App\Http\Controllers\Trainer\TrainerDashboardController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

// ── Redirect root to login ──────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

// ── Guest routes (not logged in) ───────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login',  [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Password Reset
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// ── Logout ─────────────────────────────────────────────────────
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── Admin routes ───────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Membership Plans
    Route::resource('plans', MembershipPlanController::class);
    Route::post('/plans/{plan}/restore', [MembershipPlanController::class, 'restore'])->name('plans.restore');

    // Members
    Route::get('/members',              [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/create',       [MemberController::class, 'create'])->name('members.create');
    Route::post('/members',             [MemberController::class, 'store'])->name('members.store');
    Route::get('/members/{member}',     [MemberController::class, 'show'])->name('members.show');
    Route::get('/members/{member}/edit',[MemberController::class, 'edit'])->name('members.edit');
    Route::put('/members/{member}',     [MemberController::class, 'update'])->name('members.update');
    Route::post('/members/{member}/delete',  [MemberController::class, 'softDelete'])->name('members.delete');
    Route::post('/members/{member}/restore', [MemberController::class, 'restore'])->name('members.restore');

    // Trainers
    Route::get('/trainers',               [TrainerController::class, 'index'])->name('trainers.index');
    Route::get('/trainers/{trainer}',     [TrainerController::class, 'show'])->name('trainers.show');
    Route::get('/trainers/{trainer}/edit',[TrainerController::class, 'edit'])->name('trainers.edit');
    Route::put('/trainers/{trainer}',     [TrainerController::class, 'update'])->name('trainers.update');
    Route::post('/trainers/{trainer}/approve', [TrainerController::class, 'approve'])->name('trainers.approve');
    Route::post('/trainers/{trainer}/delete',  [TrainerController::class, 'softDelete'])->name('trainers.delete');
    Route::post('/trainers/{trainer}/restore', [TrainerController::class, 'restore'])->name('trainers.restore');

    // Trainer Assignments
    Route::get('/assignments',             [TrainerAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/create',      [TrainerAssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/assignments',            [TrainerAssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/assignments/{assignment}/edit', [TrainerAssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/assignments/{assignment}',      [TrainerAssignmentController::class, 'update'])->name('assignments.update');
    Route::post('/assignments/{assignment}/delete',  [TrainerAssignmentController::class, 'softDelete'])->name('assignments.delete');

    // Billing
    Route::get('/billing',                [BillingController::class, 'index'])->name('billing.index');
    Route::get('/billing/{billing}/edit', [BillingController::class, 'edit'])->name('billing.edit');
    Route::put('/billing/{billing}',      [BillingController::class, 'update'])->name('billing.update');
});

// ── Member routes ──────────────────────────────────────────────
Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::post('/request-trainer', [MemberDashboardController::class, 'requestTrainer'])->name('requestTrainer');

    // Get Started flow
    Route::get('/getstarted',      [GetStartedController::class, 'index'])->name('getstarted');
    Route::get('/choose-plan',     [GetStartedController::class, 'choosePlan'])->name('choose-plan');
    Route::post('/save-plan',      [GetStartedController::class, 'savePlan'])->name('save-plan');
    Route::get('/apply-trainer',   [GetStartedController::class, 'applyTrainer'])->name('apply-trainer');
    Route::post('/submit-trainer', [GetStartedController::class, 'submitTrainer'])->name('submit-trainer');
});

// ── Trainer routes ─────────────────────────────────────────────
Route::middleware(['auth', 'role:trainer'])->prefix('trainer')->name('trainer.')->group(function () {
    Route::get('/dashboard', [TrainerDashboardController::class, 'index'])->name('dashboard');
});