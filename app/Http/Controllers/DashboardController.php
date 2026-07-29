<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        $employeeCount = Employee::count();
        $departmentCount = Department::count();

        return view('dashboard.index', compact(
            'employeeCount',
            'departmentCount'
        ));
    }
}   