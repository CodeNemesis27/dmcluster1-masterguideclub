<?php

use App\Http\Controllers\MemberDocumentController;
use App\Http\Middleware\RedirectToRolePanel;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified', RedirectToRolePanel::class])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:Member'])->group(function () {
    // Member-only Starter Kit pages go here.
});

// Public: this is the address inside the QR code
Route::get('/m/{member:qr_token}', MemberDocumentController::class)
    ->name('members.document');


require __DIR__ . '/settings.php';
require __DIR__ . '/site.php';
