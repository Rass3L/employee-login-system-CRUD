<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Models\Employee;
use App\Http\Controllers\AttendanceController;
use Illuminate\Http\Request;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AnnouncementController;


Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('employee.auth');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('employee.auth');

Route::resource('employees', EmployeeController::class)
    ->middleware('employee.auth');

    // Department routes //

Route::resource('departments', DepartmentController::class);

    // Announcement routes //

Route::resource('announcements', AnnouncementController::class);

    // Attendance Routes

Route::resource('attendance', AttendanceController::class)
    ->middleware('employee.auth');


Route::post('/attendance/time-in',
[AttendanceController::class,'timeIn'])
->middleware('employee.auth');


Route::post('/attendance/time-out',
[AttendanceController::class,'timeOut'])
->middleware('employee.auth');
