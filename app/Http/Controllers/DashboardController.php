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

        $recentEmployees = Employee::with('department')
            ->latest()
            ->take(5)
            ->get();

        $departments = Department::withCount('employees')
            ->orderByDesc('employees_count')
            ->get();

        return view('dashboard.index', compact(
            'employeeCount',
            'departmentCount',
            'recentEmployees',
            'departments'
        ));
    }
}