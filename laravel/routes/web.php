<?php

use App\Http\Controllers\HomeController;
use App\Http\Middleware\TrackVisit;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->middleware(['throttle:120,1', TrackVisit::class])->name('home');
Route::get('/projects/{slug}', [HomeController::class, 'project'])->middleware(['throttle:120,1', TrackVisit::class])->name('projects.show');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::post('/contact', [HomeController::class, 'contact'])->middleware('throttle:5,1')->name('contact');
