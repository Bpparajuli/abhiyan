<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Staff\BookingController as StaffBookingController;
use App\Http\Controllers\Staff\CalendarController as StaffCalendarController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\TaskController as StaffTaskController;

Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'active', 'role:super_admin,admin,editor,staff'])
    ->group(function () {

        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

        // Static routes MUST be registered before /tasks/{task} wildcard.
        Route::get('/calendar', [StaffCalendarController::class, 'index'])->name('calendar');
        Route::get('/tasks/calendar', [StaffCalendarController::class, 'index'])->name('tasks.calendar');
        Route::get('/tasks/dashboard', [StaffDashboardController::class, 'index'])->name('tasks.dashboard');

        Route::get('/tasks', [StaffTaskController::class, 'index'])->name('tasks.index');
        Route::get('/tasks/{task}', [StaffTaskController::class, 'show'])->name('tasks.show');
        Route::post('/tasks/{task}/update-status', [StaffTaskController::class, 'updateStatus'])->name('tasks.update-status');
        Route::post('/tasks/{task}/add-comment', [StaffTaskController::class, 'addComment'])->name('tasks.add-comment');

        Route::get('/bookings/{booking}', [StaffBookingController::class, 'show'])->name('bookings.show');

        Route::get('/calendar/events', [StaffCalendarController::class, 'getEvents'])->name('calendar.events');
    });
