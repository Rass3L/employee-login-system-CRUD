<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\DepartmentController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('employee.auth');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('employee.auth');

Route::get('/employees', [EmployeeController::class, 'index'])
    ->middleware('employee.auth');

Route::get('/employees/create', [EmployeeController::class, 'create'])
    ->middleware('employee.auth');

Route::post('/employees', [EmployeeController::class, 'store'])
    ->middleware('employee.auth');

Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])
    ->middleware('employee.auth'); 

Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
    ->middleware('employee.auth');


Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])
    ->middleware('employee.auth');


    // Department routes //

Route::resource('departments', DepartmentController::class);
