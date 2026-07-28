<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validate the form
        $request->validate([
            'employee_id' => 'required',
            'password' => 'required',
        ]);

        // 2. Find the employee by Employee ID
        $employee = Employee::where('employee_id', $request->employee_id)->first();

        // 3. Check if employee exists
        if (!$employee) {
            return back()->with('error', 'Employee ID not found.');
        }

        // 4. Verify the password
        if (!Hash::check($request->password, $employee->password)) {
            return back()->with('error', 'Incorrect password.');
        }

        // 5. Create a session
        session([
            'employee_id' => $employee->id,
            'employee_name' => $employee->first_name . ' ' . $employee->last_name,
        ]);

        // 6. Redirect to the dashboard
        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'employee_id',
            'employee_name',
        ]);

        return redirect('/login');
    }
}