@extends('layouts.app')

@section('title', 'Attendance')


@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Attendance Management
        </h2>

        <p class="text-muted mb-0">
            Monitor employee attendance records.
        </p>

    </div>


</div>



<div class="card border-0 shadow-sm rounded-4">


    <div class="card-body p-4">


        <div class="table-responsive">


            <table class="table align-middle">


                <thead class="table-dark">


                    <tr>

                        <th>
                            Date
                        </th>

                        <th>
                            Employee
                        </th>

                        <th>
                            Time In
                        </th>

                        <th>
                            Time Out
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>


                </thead>



                <tbody>


                @forelse($attendances as $attendance)


                    <tr>


                        <td>

                            {{ $attendance->date }}

                        </td>



                        <td>


                            <div class="fw-bold">

                                {{ $attendance->employee->first_name }}

                                {{ $attendance->employee->last_name }}

                            </div>


                            <small class="text-muted">

                                {{ $attendance->employee->employee_id }}

                            </small>


                        </td>




                        <td>

                            {{ $attendance->time_in ?? '--' }}

                        </td>




                        <td>

                            {{ $attendance->time_out ?? '--' }}

                        </td>




                        <td>


                            @if($attendance->status == 'Late')

                                <span class="badge bg-warning text-dark">

                                    Late

                                </span>


                            @else


                                <span class="badge bg-success">

                                    Present

                                </span>


                            @endif


                        </td>



                    </tr>



                @empty


                    <tr>

                        <td colspan="5" class="text-center text-muted py-4">

                            No attendance records yet.

                        </td>


                    </tr>



                @endforelse



                </tbody>


            </table>


        </div>


    </div>


</div>



@endsection