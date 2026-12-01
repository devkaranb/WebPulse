<?php

use App\Http\Controllers\GoogleAuthController;
use App\Livewire\Dashboard;
use App\Livewire\ScanReport;
use App\Livewire\Settings;
use App\Livewire\WebsiteDetail;
use App\Livewire\Websites;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');

Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->middleware('throttle:10,1')
    ->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->middleware('throttle:20,1')
    ->name('auth.google.callback');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('home');
    })->middleware('throttle:10,1')->name('logout');

    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/websites', Websites::class)->name('websites.index');
    Route::get('/sites/{website}', WebsiteDetail::class)->whereNumber('website')->name('sites.show');
    Route::get('/scans/{scan}', ScanReport::class)->whereNumber('scan')->name('scans.show');
    Route::get('/settings', Settings::class)->name('settings');
});
