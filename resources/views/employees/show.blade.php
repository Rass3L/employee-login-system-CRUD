@extends('layouts.app')

@section('title', 'Employee Profile')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            Employee Profile
        </h2>

        <p class="text-muted">
            Complete employee information.
        </p>
    </div>


    <div>

        <a href="/employees" class="btn btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>

        <a href="/employees/{{ $employee->id }}/edit" class="btn btn-warning rounded-3">
            <i class="bi bi-pencil"></i>
            Edit
        </a>

    </div>

</div>



<!-- PROFILE HEADER -->

<div class="card border-0 shadow-sm rounded-4 mb-4 profile-header">

    <div class="card-body p-4">

        <div class="row align-items-center">

            <div class="col-md-3 text-center">

                @if($employee->profile_image)

                    <img src="{{ asset('storage/'.$employee->profile_image) }}"
                         class="rounded-circle shadow profile-photo">

                @else

                    <div class="rounded-circle bg-primary text-white 
                                d-flex justify-content-center align-items-center 
                                mx-auto profile-photo">

                        {{ strtoupper(substr($employee->first_name,0,1)) }}
                        {{ strtoupper(substr($employee->last_name,0,1)) }}

                    </div>

                @endif

            </div>


            <div class="col-md-9">

                <h2 class="fw-bold mb-2">
                    {{ $employee->first_name }}
                    {{ $employee->last_name }}
                </h2>


                <p class="text-muted fs-5 mb-3">
                    {{ $employee->position }}
                </p>


                <div class="mb-3">

                    <span class="badge bg-light text-dark border me-2 p-2">

                        <i class="bi bi-person-badge"></i>

                        {{ $employee->employee_id }}

                    </span>


                    <span class="badge bg-light text-dark border p-2">

                        <i class="bi bi-building"></i>

                        {{ $employee->department?->department_name }}

                    </span>

                </div>



                @if($employee->status == 'Active')

                    <span class="badge bg-success px-3 py-2">
                        <i class="bi bi-check-circle"></i>
                        Active Employee
                    </span>


                @elseif($employee->status == 'Inactive')

                    <span class="badge bg-warning text-dark px-3 py-2">
                        Inactive
                    </span>


                @else

                    <span class="badge bg-danger px-3 py-2">
                        Resigned
                    </span>

                @endif


            </div>

        </div>

    </div>

</div>




<!-- INFORMATION -->

<div class="row">


    <!-- LEFT SIDE -->

    <div class="col-md-8">

        <!-- PERSONAL INFORMATION -->

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-person-circle"></i>
                Personal Information
            </h5>


            <div class="row">


                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        First Name
                    </label>

                    <p>
                        {{ $employee->first_name }}
                    </p>

                </div>



                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        Last Name
                    </label>

                    <p>
                        {{ $employee->last_name }}
                    </p>

                </div>



                <div class="col-md-12 mb-3">

                    <label class="fw-bold">
                        Email Address
                    </label>

                    <p>
                        {{ $employee->email }}
                    </p>

                </div>


            </div>


        </div>

    </div>



    <!-- EMPLOYMENT INFORMATION -->

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">


            <h5 class="fw-bold mb-4">

                <i class="bi bi-briefcase"></i>

                Employment Information

            </h5>



            <div class="row">


                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        Employee ID
                    </label>

                    <p>
                        {{ $employee->employee_id }}
                    </p>

                </div>



                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        Department
                    </label>

                    <p>
                        {{ $employee->department?->department_name }}
                    </p>

                </div>



                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        Position
                    </label>

                    <p>
                        {{ $employee->position }}
                    </p>

                </div>



                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        Status
                    </label>

                    <div>

                        @if($employee->status == 'Active')

                            <span class="badge bg-success px-3 py-2">
                                <i class="bi bi-check-circle"></i>
                                Active
                            </span>


                        @elseif($employee->status == 'Inactive')

                            <span class="badge bg-warning text-dark px-3 py-2">
                                <i class="bi bi-pause-circle"></i>
                                Inactive
                            </span>


                        @elseif($employee->status == 'Resigned')

                            <span class="badge bg-danger px-3 py-2">
                                <i class="bi bi-x-circle"></i>
                                Resigned
                            </span>

                        @endif

                    </div>

                </div>


            </div>


        </div>

    </div>


    


        <!-- ATTENDANCE -->

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body">

                <h5 class="fw-bold mb-4">
                    Attendance History
                </h5>


                <table class="table">

                    <thead>

                        <tr>
                            <th>Date</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>

                    </thead>


                    <tbody>

                        <tr>

                            <td colspan="4" class="text-center text-muted">
                                No attendance records yet
                            </td>

                        </tr>

                    </tbody>


                </table>


            </div>

        </div>



    </div>





    <!-- QR CODE -->

    <div class="col-md-4">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center">

                <h5 class="fw-bold mb-4">
                    Employee QR Code
                </h5>


                <div class="border rounded-4 p-5 mb-3">

                    <i class="bi bi-qr-code"
                       style="font-size:100px;">
                    </i>

                </div>


                <h6>
                    {{ $employee->employee_id }}
                </h6>


                <p class="text-muted">
                    Scan for attendance
                </p>


            </div>

        </div>

    </div>


</div>

<style>

.profile-photo {

    width:140px;
    height:140px;
    object-fit:cover;

}


.profile-header {

    transition:0.3s ease;

}


.profile-header:hover {

    transform:translateY(-3px);

    box-shadow:
    0 10px 25px rgba(0,0,0,0.12)!important;

}


.badge {

    font-size:0.85rem;

}

</style>


@endsection