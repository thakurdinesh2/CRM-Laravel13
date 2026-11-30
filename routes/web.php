<?php

use App\Http\Controllers\CandidateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\FollowupController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PlacementController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
    Route::get('/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');
    Route::post('/candidates', [CandidateController::class, 'store'])->name('candidates.store');
    Route::get('/candidates/{candidate}', [CandidateController::class, 'show'])->name('candidates.show');
    Route::get('/candidates/{candidate}/edit', [CandidateController::class, 'edit'])->name('candidates.edit');
    Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update');
    Route::post('/candidates/{candidate}/placement', [CandidateController::class, 'assign'])->name('candidates.assign');
    Route::post('/candidates/{candidate}/documents', [CandidateController::class, 'document'])->name('candidates.document');
    Route::post('/candidates/{candidate}/followups', [CandidateController::class, 'followup'])->name('candidates.followup');

    Route::get('/employers', [EmployerController::class, 'index'])->name('employers.index');
    Route::get('/employers/create', [EmployerController::class, 'create'])->name('employers.create');
    Route::post('/employers', [EmployerController::class, 'store'])->name('employers.store');
    Route::get('/employers/{employer}/edit', [EmployerController::class, 'edit'])->name('employers.edit');
    Route::put('/employers/{employer}', [EmployerController::class, 'update'])->name('employers.update');

    Route::get('/demands', [DemandController::class, 'index'])->name('demands.index');
    Route::get('/demands/create', [DemandController::class, 'create'])->name('demands.create');
    Route::post('/demands', [DemandController::class, 'store'])->name('demands.store');
    Route::get('/demands/{demand}', [DemandController::class, 'show'])->name('demands.show');
    Route::get('/demands/{demand}/edit', [DemandController::class, 'edit'])->name('demands.edit');
    Route::put('/demands/{demand}', [DemandController::class, 'update'])->name('demands.update');
    Route::post('/demands/{demand}/placement', [DemandController::class, 'assign'])->name('demands.assign');
    Route::post('/demands/{demand}/receipts', [DemandController::class, 'receipt'])->name('demands.receipt');

    Route::get('/placements', [PlacementController::class, 'index'])->name('placements.index');
    Route::post('/placements', [PlacementController::class, 'store'])->name('placements.store');
    Route::post('/placements/{placement}/stage', [PlacementController::class, 'move'])->name('placements.move');

    Route::get('/followups', [FollowupController::class, 'index'])->name('followups.index');
    Route::post('/followups', [FollowupController::class, 'store'])->name('followups.store');
    Route::post('/followups/{followup}/done', [FollowupController::class, 'done'])->name('followups.done');

    Route::get('/receipts', [ReceiptController::class, 'index'])->name('receipts.index');
    Route::post('/receipts', [ReceiptController::class, 'store'])->name('receipts.store');

    Route::get('/documents/{document}', DocumentController::class)->name('documents.show');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/settings/password', [SettingController::class, 'password'])->name('settings.password');

    Route::middleware('owner')->group(function () {
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::post('/staff/{user}/toggle', [StaffController::class, 'toggle'])->name('staff.toggle');
        Route::post('/staff/{user}/password', [StaffController::class, 'reset'])->name('staff.reset');
    });
});
