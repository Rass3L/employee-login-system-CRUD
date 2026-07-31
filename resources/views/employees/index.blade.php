@extends('layouts.app')

@section('title', 'Employees')

@section('content')

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Employees</h2>
        <p class="text-muted mb-0">
            Manage all employee records in your organization.
        </p>
    </div>

    <div class="d-flex gap-2">

        <button class="btn btn-outline-secondary rounded-3 px-4">
            <i class="bi bi-download me-2"></i>
            Export
        </button>

        <a href="{{ route('employees.create') }}"
           class="btn btn-primary rounded-3 px-4">

            <i class="bi bi-person-plus-fill me-2"></i>

            Add Employee

        </a>

    </div>

</div>


<!-- Statistics -->
<div class="row g-4 mb-4">

    <!-- Total Employees -->
    <div class="col-lg-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Active Employees
                    </small>

                    <h2 class="fw-bold mb-0">

                        {{ $employees->where('status','Active')->count() }}

                    </h2>

                </div>

                <div
                    class="bg-primary bg-opacity-10 rounded-circle d-flex justify-content-center align-items-center"
                    style="width:80px;height:80px;">

                    <i class="bi bi-people-fill text-primary fs-2"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Departments -->
    <div class="col-lg-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Departments
                    </small>

                    <h2 class="fw-bold mb-0">

                        {{ $employees->pluck('department_id')->unique()->count() }}

                    </h2>

                </div>

                <div
                    class="bg-success bg-opacity-10 rounded-circle d-flex justify-content-center align-items-center"
                    style="width:80px;height:80px;">

                    <i class="bi bi-building-fill text-success fs-2"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Active Employees -->
    <div class="col-lg-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Active Employees
                    </small>

                    <h2 class="fw-bold mb-0">

                        {{ $employees->where('status','Active')->count() }}

                    </h2>

                </div>

                <div
                    class="bg-warning bg-opacity-10 rounded-circle d-flex justify-content-center align-items-center"
                    style="width:80px;height:80px;">

                    <i class="bi bi-check-circle-fill text-warning fs-2"></i>

                </div>

            </div>

        </div>

    </div>

</div>



<!-- Search Card -->
<div class="card border-0 shadow rounded-4 mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-6">

                <div class="input-group">

                    <span class="input-group-text bg-white border-end-0">

                        <i class="bi bi-search"></i>

                    </span>

                    <input
                        type="text"
                        class="form-control border-start-0"
                        placeholder="Search employee...">

                </div>

            </div>

            <div class="col-md-6 text-end">

                <span class="badge bg-primary fs-6 px-3 py-2">

                    Total Employees :
                    {{ $employees->count() }}

                </span>

            </div>

        </div>

    </div>

</div>


<!-- Employee Table -->
<div class="card border-0 shadow rounded-4">

<div class="table-responsive">

<table class="table align-middle mb-0">

<thead class="table-dark">

<tr>

<th>Photo</th>

<th>Employee ID</th>

<th>Employee</th>

<th>Department</th>

<th>Position</th>

<th>Status</th>

<th width="140" class="text-center">
Actions
</th>

</tr>

</thead>

<tbody>

<tr>

@foreach($employees as $employee)

<tr>

    <!-- Photo -->

    <td>

    @if($employee->profile_image)

    <img src="{{ asset('storage/'.$employee->profile_image) }}"
        class="rounded-circle"
        style="width:45px;height:45px;object-fit:cover;">

    @else

    <div
    class="rounded-circle bg-primary text-white fw-bold d-flex justify-content-center align-items-center"
    style="width:45px;height:45px;">

    {{ strtoupper(substr($employee->first_name,0,1)) }}
    {{ strtoupper(substr($employee->last_name,0,1)) }}

    </div>

    @endif

    </td>

    <!-- Employee ID Badge -->
    <td>

        <span class="badge bg-light text-dark border px-3 py-2">

            {{ $employee->employee_id }}

        </span>

    </td>

    <!-- Employee -->

    <td>

        <div>

            <div class="fw-bold">

                {{ $employee->first_name }}
                {{ $employee->last_name }}

            </div>


            <small class="text-muted">

                {{ $employee->email }}

            </small>

        </div>

    </td>


    <!-- Department -->
    <td>

        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">

            {{ $employee->department?->department_name }}

        </span>

    </td>

    <!-- Position -->
    <td>

        {{ $employee->position }}

    </td>

    <!-- Status -->

    <td>

    @if($employee->status == 'Active')

    <span class="badge bg-success">
        Active
    </span>

    @elseif($employee->status == 'Inactive')

    <span class="badge bg-warning text-dark">
        Inactive
    </span>

    @else

    <span class="badge bg-danger">
        Resigned
    </span>

    @endif

    </td>

    <!-- Actions -->
    <td class="text-center">

        <div class="d-flex justify-content-center gap-2">

            <!-- View -->
            <a href="/employees/{{ $employee->id }}"
               class="btn btn-info btn-sm rounded-2">

                <i class="bi bi-eye-fill"></i>

            </a>

            <!-- Edit -->
            <a href="/employees/{{ $employee->id }}/edit"
               class="btn btn-warning btn-sm rounded-2">

                <i class="bi bi-pencil-fill"></i>

            </a>

            <!-- Delete -->
            <form
                action="/employees/{{ $employee->id }}"
                method="POST"
                class="d-inline">

                @csrf
                @method('DELETE')

                <button
                    class="btn btn-danger btn-sm rounded-2"
                    onclick="return confirm('Delete this employee?')">

                    <i class="bi bi-trash-fill"></i>

                </button>

            </form>

        </div>

    </td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@endsection