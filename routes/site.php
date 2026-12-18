<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website (Masterguide Club, Davao Mission)
|--------------------------------------------------------------------------
| Loaded from routes/web.php with:  require __DIR__.'/site.php';
| Only the Members page uses the database. The other pages are plain views.
*/

Route::view('/', 'site.homepage')->name('site.homepage');
Route::view('/about', 'site.about')->name('site.about');
Route::view('/programs', 'site.programs')->name('site.programs');
Route::get('/members', [MemberController::class, 'index'])->name('site.members');
