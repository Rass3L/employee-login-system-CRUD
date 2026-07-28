<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|unique:employees',
            'first_name'  => 'required',
            'last_name'   => 'required',
            'email'       => 'required|email|unique:employees',
            'password'    => 'required|min:6',
            'department'  => 'required',
            'position'    => 'required',
        ]);

        Employee::create([
            'employee_id' => $request->employee_id,
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'email'       => $request->email,
            'password'    => bcrypt($request->password),
            'department'  => $request->department,
            'position'    => $request->position,
        ]);

        return redirect('/employees')
            ->with('success', 'Employee added successfully!');
        }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
{
    $request->validate([
        'employee_id' => 'required|unique:employees,employee_id,' . $employee->id,
        'first_name'  => 'required',
        'last_name'   => 'required',
        'email'       => 'required|email|unique:employees,email,' . $employee->id,
        'department'  => 'required',
        'position'    => 'required',
    ]);

    $employee->update([
        'employee_id' => $request->employee_id,
        'first_name'  => $request->first_name,
        'last_name'   => $request->last_name,
        'email'       => $request->email,
        'department'  => $request->department,
        'position'    => $request->position,
    ]);

    return redirect('/employees')
        ->with('success', 'Employee updated successfully!');
    } 
    
    
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect('/employees')
            ->with('success', 'Employee deleted successfully!');
    }
}    