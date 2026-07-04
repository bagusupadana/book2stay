<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\BookingWebController;

Route::get('/', fn() => view('pages.home'))->name('home');
Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/accommodation', fn() => view('pages.accommodation'))->name('accommodation');
Route::get('/contact', fn() => view('pages.contact'))->name('contact');

Route::post('/booking', [BookingWebController::class, 'store'])->name('booking.store');

Route::get('/booking/{id}', fn($id) => view('pages.booking-detail', ['id' => $id]))->name('booking.detail');
Route::get('/booking/{id}/edit', fn($id) => view('pages.booking-edit', ['id' => $id]))->name('booking.edit');
Route::get('/payment/{id}', fn($id) => view('pages.payment', ['id' => $id]))->name('payment');
