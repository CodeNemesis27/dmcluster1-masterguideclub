<?php

use App\Http\Controllers\MemberPersonalDataSheetController;
use App\Http\Middleware\RedirectToRolePanel;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified', RedirectToRolePanel::class])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:Member'])->group(function () {
    // Member-only Starter Kit pages go here.
});

Route::get('/pds/{member:uuid}', MemberPersonalDataSheetController::class)
    ->middleware('throttle:30,1')
    ->name('members.personal-data-sheet');

require __DIR__ . '/settings.php';
require __DIR__ . '/site.php';
