<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// সব কন্ট্রোলার এখানে ইমপোর্ট করতে হবে (আপনার প্রজেক্টের পাথ অনুযায়ী)
use App\Http\Controllers\AnyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisteredUserController;

use App\Http\Controllers\ImageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AddUserByAdminController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\Auth\RegisterController;
use App\Models\Blog; // Laravel 12 এ মডেল সাধারণত app/Models এ থাকে


Route::get('/', [AnyController::class, 'index']);

// Authentication Routes
Auth::routes(['verify' => true]);

// Home & Search
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('verified');
Route::post('find-person', [HomeController::class, 'search'])->name('find-person');













