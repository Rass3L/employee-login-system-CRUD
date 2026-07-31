@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Welcome Section -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Good Morning, {{ session('employee_name') }} 👋
        </h2>

        <p class="text-muted mb-0">
            Welcome back! Here's what's happening today.
        </p>

    </div>

    <div class="text-end">

        <small class="text-muted">
            Today
        </small>

        <h5 class="fw-bold mb-0">
            {{ now()->format('F d, Y') }}
        </h5>

    </div>

</div>

<!-- Statistics -->
<div class="row g-4">

    <!-- Employees -->
    <div class="col-lg-3 col-md-6">

        <div class="card border-0 shadow-lg rounded-4 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="text-muted mb-2">
                        Employees
                    </h6>

                    <h2 class="fw-bold">
                        {{ $employeeCount }}
                    </h2>

                    <small class="text-secondary">
                        Total Employees
                    </small>

                </div>

                <div class="bg-primary bg-opacity-10 rounded-circle p-3">

                    <i class="bi bi-people-fill text-primary fs-2"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Departments -->
    <div class="col-lg-3 col-md-6">

        <div class="card border-0 shadow-lg rounded-4 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="text-muted mb-2">
                        Departments
                    </h6>

                    <h2 class="fw-bold">
                        {{ $departmentCount }}
                    </h2>

                    <small class="text-secondary">
                        Active Departments
                    </small>

                </div>

                <div class="bg-success bg-opacity-10 rounded-circle p-3">

                    <i class="bi bi-building-fill text-success fs-2"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Messages -->
    <div class="col-lg-3 col-md-6">

        <div class="card border-0 shadow-lg rounded-4 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="text-muted mb-2">
                        IT Tickets
                    </h6>

                    <h2 class="fw-bold">
                        0
                    </h2>

                    <small class="text-secondary">
                        Open Requests
                    </small>

                </div>

                <div class="bg-info bg-opacity-10 rounded-circle p-3">

                    <i class="bi bi-chat-dots-fill text-info fs-2"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Notifications -->
    <div class="col-lg-3 col-md-6">

        <div class="card border-0 shadow-lg rounded-4 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="text-muted mb-2">
                        Notifications
                    </h6>

                    <h2 class="fw-bold">
                        0
                    </h2>

                    <small class="text-secondary">
                        New Alerts
                    </small>

                </div>

                <div class="bg-warning bg-opacity-10 rounded-circle p-3">

                    <i class="bi bi-bell-fill text-warning fs-2"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Quick Actions -->
<div class="card border-0 shadow-lg rounded-4 mt-5">

    <div class="card-body">

        <h4 class="fw-bold mb-4">

            Quick Actions

        </h4>

        <div class="row g-3">

            <div class="col-md-4">

                <a href="/employees/create"
                   class="btn btn-primary w-100 py-3 rounded-3">

                    <i class="bi bi-person-plus-fill me-2"></i>

                    Add Employee

                </a>

            </div>

            <div class="col-md-4">

                <a href="/departments/create"
                   class="btn btn-success w-100 py-3 rounded-3">

                    <i class="bi bi-building-add me-2"></i>

                    Add Department

                </a>

            </div>

            <div class="col-md-4">

                <button class="btn btn-dark w-100 py-3 rounded-3">

                    <i class="bi bi-chat-dots-fill me-2"></i>

                    Open IT Help Desk

                </button>

            </div>

        </div>

    </div>

</div>

<!-- Recent Employees -->
<div class="card border-0 shadow-lg rounded-4 mt-4">

    <div class="card-body">

        <h4 class="fw-bold mb-4">

            Recent Employees

        </h4>

        @forelse($recentEmployees as $employee)

        <div class="d-flex align-items-center mb-4">

        <div class="rounded-circle bg-primary text-white fw-bold
                    d-flex justify-content-center align-items-center me-3"
            style="width:50px; height:50px;">

            {{ strtoupper(substr($employee->first_name,0,1)) }}
            {{ strtoupper(substr($employee->last_name,0,1)) }}

        </div>

        <div class="flex-grow-1">

            <div class="fw-bold">

                {{ $employee->first_name }}
                {{ $employee->last_name }}

            </div>

            <small class="text-muted" d-block>

                {{  $employee->email }}

            </small>
            
            <span class="badge bg-success-subtle text-success mt-2">

                {{ $employee->department?->department_name }}

            </span>

            <small class="text-muted d-block mt-2">

                {{ $employee->position }}

            </small>
        </div>

</div>

@empty

<div class="text-center py-4">

    <i class="bi bi-person-x fs-1 text-secondary"></i>

    <p class="text-muted mt-3 mb-0">

        No employees found.

    </p>

</div>

@endforelse

    </div>

</div>

@endsection