<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::post('/briefing', [SiteController::class, 'briefing'])->middleware('throttle:5,1')->name('briefing.store');
