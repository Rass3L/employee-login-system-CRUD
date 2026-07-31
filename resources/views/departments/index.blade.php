@extends('layouts.app')

@section('title', 'Departments')

@section('content')

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Departments
        </h2>

        <p class="text-muted mb-0">
            Manage all company departments.
        </p>

    </div>

    <a href="{{ route('departments.create') }}"
       class="btn btn-primary rounded-3 px-4">

        <i class="bi bi-building-add me-2"></i>

        Add Department

    </a>

</div>

<!-- Statistics -->
<div class="row g-4 mb-4">

    <div class="col-md-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Total Departments
                        </small>

                        <h2 class="fw-bold mb-0">
                            {{ $departments->count() }}
                        </h2>

                    </div>

                    <div class="bg-success bg-opacity-10 rounded-circle p-3">

                        <i class="bi bi-building-fill text-success fs-2"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Active
                        </small>

                        <h2 class="fw-bold mb-0">
                            {{ $departments->count() }}
                        </h2>

                    </div>

                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">

                        <i class="bi bi-check-circle-fill text-primary fs-2"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Status
                        </small>

                        <h5 class="fw-bold text-success mb-0">
                            Operational
                        </h5>

                    </div>

                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">

                        <i class="bi bi-diagram-3-fill text-warning fs-2"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Success Alert -->
@if(session('success'))

<div class="alert alert-success shadow-sm rounded-3">

    <i class="bi bi-check-circle-fill me-2"></i>

    {{ session('success') }}

</div>

@endif

<!-- Search -->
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
                        placeholder="Search department...">

                </div>

            </div>

            <div class="col-md-6 text-end">

                <button class="btn btn-outline-secondary">

                    <i class="bi bi-download me-2"></i>

                    Export

                </button>

            </div>

        </div>

    </div>

</div>

<!-- Table -->
<div class="card border-0 shadow rounded-4">

    <div class="card-body p-0">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th style="width:80px;">
                        ID
                    </th>

                    <th>
                        Department
                    </th>

                    <th style="width:180px;">
                        Status
                    </th>

                    <th class="text-center" style="width:140px;">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($departments as $department)

                <tr>

                    <td>

                        <span class="badge bg-light text-dark border px-3 py-2">

                            {{ $department->id }}

                        </span>

                    </td>

                    <td>

                        <div class="d-flex align-items-center">

                            <div class="rounded-circle bg-success text-white fw-bold
                                        d-flex justify-content-center align-items-center me-3"
                                 style="width:45px;height:45px;">

                                {{ strtoupper(substr($department->department_name,0,1)) }}

                            </div>

                            <div>

                                <div class="fw-bold">

                                    {{ $department->department_name }}

                                </div>

                                <small class="text-muted">

                                    Company Department

                                </small>

                            </div>

                        </div>

                    </td>

                    <td>

                        <span class="badge bg-success-subtle text-success">

                            Active

                        </span>

                    </td>

                    <td class="text-center">

                        <a href="{{ route('departments.edit',$department->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        <form
                            action="{{ route('departments.destroy',$department->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this department?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="text-center py-5 text-muted">

                        <i class="bi bi-building display-5"></i>

                        <br><br>

                        No departments found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection