<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServicesController;
use Illuminate\Support\Facades\Route;

// --------------------- Page Routes --------------------------

Route::get('/', [PageController::class, 'welcome'])->name('welcome');

Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/home', [PageController::class, 'home'])->name('home');



// --------------------- Booking Routes ------------------------
 
Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');

Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');

Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');

Route::delete('/booking/delete/{id}', [BookingController::class, 'delete'])->name('booking.delete');

Route::get('/booking/edit/{id}', [BookingController::class, 'edit'])->name('booking.edit');

Route::patch('/booking/update/{id}', [BookingController::class, 'update'])->name('booking.update');



// --------------------- Course Routes ------------------------

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

Route::get('/courses/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');

Route::post('/courses/store', [CourseController::class, 'store'])->name('courses.store');

Route::delete('/courses/delete/{id}', [CourseController::class, 'delete'])->name('courses.delete');

Route::patch('/courses/update/{id}', [CourseController::class, 'update'])->name('courses.update');

Route::get('/courses/edit/{id}', [CourseController::class, 'edit'])->name('courses.edit');




// --------------------- Service Routes ------------------------

Route::get('/services', [ServicesController::class, 'index'])->name('services.index');

Route::get('/services/create', [ServicesController::class, 'create'])->name('services.create');

Route::post('/services/store', [ServicesController::class, 'store'])->name('services.store');



// --------------------- Enrollment Routes ------------------------

Route::get('/enrollment/index', [EnrollmentController::class, 'index'])->name('enrollment.index');

Route::get('/enrollment/enroll', [EnrollmentController::class, 'enroll'])->name('enrollment.create');
 
Route::post('/enrollment/store', [EnrollmentController::class, 'store'])->name('enrollment.store');

Route::delete('/enrollment/delete/{id}', [EnrollmentController::class, 'delete'])->name('enrollment.delete');

Route::patch('/enrollment/update/{id}', [EnrollmentController::class, 'update'])->name('enrollment.update');

Route::get('/enrollment/edit/{id}', [EnrollmentController::class, 'edit'])->name('enrollment.edit');  