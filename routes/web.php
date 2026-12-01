<?php

use App\Http\Controllers\CarAlertController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\NotificationInboxController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');

Route::middleware('auth')->group(function () {
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::get('/my-listings', [ListingController::class, 'myListings'])->name('my-listings');
    Route::get('/saved', [ListingController::class, 'saved'])->name('saved');
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::patch('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/listings/{listing}/save', [ListingController::class, 'save'])->name('listings.save');
    Route::delete('/listings/{listing}/unsave', [ListingController::class, 'unsave'])->name('listings.unsave');
    Route::post('/notifications/read-all', [NotificationInboxController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/{id}/open', [NotificationInboxController::class, 'open'])->name('notifications.open');
    Route::post('/alerts', [CarAlertController::class, 'store'])->name('alerts.store');
    Route::delete('/alerts/{alert}', [CarAlertController::class, 'destroy'])->name('alerts.destroy');
});

Route::get('/listings/{listing}/similar', [ListingController::class, 'similar'])->name('listings.similar');

Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');

Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');

require __DIR__.'/auth.php';
