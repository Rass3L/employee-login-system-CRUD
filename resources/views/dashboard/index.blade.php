@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h2>Employee Dashboard</h2>

<p class="text-muted">
    Human Resource Information System
</p>

<hr>

<div class="row">

<div class="col-md-4 mb-4">

    <div class="card shadow-1g border-0 rounded-4 h-100">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="text-muted">
                        Employees
                    </h6>

                    <h1 class="fw-bold">
                        {{ $employeeCount }}
                    </h1>

                    <small class="text-secondary">
                        Total Employees
                    </small>

                </div>

                

                <div>

                    <i class="bi bi-people-fill text-primary"
                       style="font-size:60px;">
                    </i>

                </div>

            </div>

        </div>

    </div>

</div>

    <div class="col-md-4 mb-4">

        <div class="card shadow-1g border-0 rounded-4 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Departments
                        </h6>

                        <h1 class="fw-bold">
                            {{ $departmentCount }}
                        </h1>

                        <small class="text-secondary">
                            Active Departments
                        </small>

                    </div>
                    
                    <div>

                        <i class="bi bi-building text-success"
                            style="font-size:60px;">
                        </i>
                    
                    </div>
                
                </div>
            
            </div>
        
        </div>
    
    </div>                

        <div class="col-md-4 mb-4">

            <div class="card shadow-1g border-0 rounded-4 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="text-muted">
                                Attendance
                            </h6>

                            <h1 class="fw-bold">
                                Today
                            </h1>

                            <small class="text-secondary">
                                Check-in Status/Comming Soon..
                            </small>

                            </div>

                            <div>

                                <i class="bi bi-calendar-check-fill text-warning"
                                    style="font-size:60px;">
                                </i>

                            </div>
                                
                        </div>

                    </div>

                </div>

            </div>

        </div>


<div class="mt-4">

    <a href="/employees" class="btn btn-primary">
        <i class="bi bi-people-fill"></i>
        Manage Employees
    </a>

</div>

@endsection