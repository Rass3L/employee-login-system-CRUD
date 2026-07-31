<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;


class AttendanceController extends Controller
{

    // Show attendance records
    public function index()
    {

        $attendances = Attendance::with('employee')
            ->latest()
            ->get();


        return view('attendance.index', compact('attendances'));

    }



    // Employee time in
    public function timeIn(Request $request)
    {

        $employee = Employee::find($request->employee_id);


        Attendance::create([

            'employee_id' => $employee->id,

            'date' => Carbon::today(),

            'time_in' => Carbon::now(),

            'status' => 'Present'

        ]);


        return back()->with(
            'success',
            'Time in recorded successfully'
        );

    }




    // Employee time out
    public function timeOut(Request $request)
    {

        $attendance = Attendance::where(
            'employee_id',
            $request->employee_id
        )
        ->whereDate(
            'date',
            Carbon::today()
        )
        ->first();



        if($attendance)
        {

            $attendance->update([

                'time_out' => Carbon::now()

            ]);

        }



        return back()->with(
            'success',
            'Time out recorded successfully'
        );


    }



}