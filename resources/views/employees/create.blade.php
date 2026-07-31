@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            <h3>Add Employee</h3>
                @if ($errors->any())

                    <div class="alert alert-danger">

                        <strong>Please fix the following errors:</strong>

                        <ul class="mb-0 mt-2">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

            @endif
        </div>

        <div class="card-body">

            <form action="{{ route('employees.store') }}" 
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label>Employee ID</label>
                    <input
                        type="text"
                        name="employee_id"
                        class="form-control"
                        value="{{ old('employee_id') }}"> 

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Profile Picture
                    </label>

                    <input
                        type="file"
                        name="profile_image"
                        class="form-control"
                        accept="image/*">

                </div>

                <div class="mb-3">
                    <label>First Name</label>
                    <input
                        type="text"
                        name="first_name"
                        class="form-control"
                        value="{{ old('first_name') }}">
                </div>

                <div class="mb-3">
                    <label>Last Name</label>
                    <input
                        type="text"
                        name="last_name"
                        class="form-control"
                        value="{{ old('last_name') }}">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}">
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control">
                </div>

                <div class="mb-3">
                    
                    <label>Department</label>

                    <select
                        name="department_id"
                        class="form-select">

                        <option value="">-- Select Department --</option>

                        @foreach($departments as $department)

                            <option
                                value="{{ $department->id }}"
                                {{ old('department_id') == $department->id ? 'selected' : '' }}>

                                {{ $department->department_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">
                    <label>Position</label>
                    <input
                        type="text"
                        name="position"
                        class="form-control"
                        value="{{ old('position') }}">
                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Status
                    </label>

                    <select name="status" class="form-select">

                        <option value="Active">
                            Active
                        </option>

                        <option value="Inactive">
                            Inactive
                        </option>

                        <option value="Resigned">
                            Resigned
                        </option>

                    </select>

                </div>

                <button type="submit" class="btn btn-success">
                    Save Employee
                </button>

                <a href="/employees" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>
@endsection