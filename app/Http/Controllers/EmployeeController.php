<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\Department;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();

        return view('employees.index', compact('employees'));
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function create()
    {
    $departments = Department::orderBy('department_name')->get();

    return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {   
    $request->validate([

        'employee_id'   => 'required|unique:employees',
        'first_name'    => 'required',
        'last_name'     => 'required',
        'email'         => 'required|email|unique:employees',
        'password'      => 'required|min:6',
        'department_id' => 'required|exists:departments,id',
        'position'      => 'required',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'        => 'required|in:Active,Inactive,Resigned'
    ]);

    $profileImage = null;

    if ($request->hasFile('profile_image')) {

        $profileImage = $request->file('profile_image')
                                ->store('profiles', 'public');

    }

    Employee::create([
        'employee_id'   => $request->employee_id,
        'first_name'    => $request->first_name,
        'last_name'     => $request->last_name,
        'email'         => $request->email,
        'password'      => bcrypt($request->password),
        'department_id' => $request->department_id,
        'position'      => $request->position,
        'profile_image' => $profileImage,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('employees.index')
        ->with('success', 'Employee added successfully!');
    }

    public function edit(Employee $employee)
    {
        $departments = Department::orderBy('department_name')->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
    $request->validate([
        'employee_id'   => 'required|unique:employees,employee_id,' . $employee->id,
        'first_name'    => 'required',
        'last_name'     => 'required',
        'email'         => 'required|email|unique:employees,email,' . $employee->id,
        'department_id' => 'required|exists:departments,id',
        'position'      => 'required',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'        => 'required|in:Active,Inactive,Resigned'
    ]);


    $profileImage = $employee->profile_image;


    if ($request->hasFile('profile_image')) {

        $profileImage = $request->file('profile_image')
                                ->store('profiles', 'public');

    }


    $employee->update([

        'employee_id'   => $request->employee_id,
        'first_name'    => $request->first_name,
        'last_name'     => $request->last_name,
        'email'         => $request->email,
        'department_id' => $request->department_id,
        'position'      => $request->position,
        'profile_image' => $profileImage,
        'status'        => $request->status,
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