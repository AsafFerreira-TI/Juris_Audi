<?php

use App\Http\Controllers\GoogleCalendarController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->prefix('agenda-google')
    ->name('google-calendar.')
    ->group(function () {

        Route::get(
            '/',
            [GoogleCalendarController::class, 'index']
        )->name('index');

        Route::get(
            '/eventos',
            [GoogleCalendarController::class, 'events']
        )->name('events');

        Route::post(
            '/eventos',
            [GoogleCalendarController::class, 'store']
        )->name('store');

    });
