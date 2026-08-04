@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            <h3>Edit Employee</h3>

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

            <form action="{{ route('employees.update', $employee->id) }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Employee ID</label>
                    <input
                        type="text"
                        name="employee_id"
                        class="form-control"
                        value="{{ $employee->employee_id }}"
                    >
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

                    @if($employee->profile_image)

                        <img
                            src="{{ asset('storage/'.$employee->profile_image) }}"
                            class="rounded-circle mt-3"
                            style="width:120px;height:120px;object-fit:cover;">

                    @endif

                </div>

                <div class="mb-3">
                    <label>First Name</label>
                    <input
                        type="text"
                        name="first_name"
                        class="form-control"
                        value="{{ $employee->first_name }}"
                    >
                </div>

                <div class="mb-3">
                    <label>Last Name</label>
                    <input
                        type="text"
                        name="last_name"
                        class="form-control"
                        value="{{ $employee->last_name }}"
                    > 
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ $employee->email }}"
                    >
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

                    <select name="department_id" class="form-select">

                        @foreach($departments as $department)

                            <option
                                value="{{ $department->id }}"
                                {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>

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
                        value="{{ $employee->position }}"
                    >
                </div>  

               <div class="mb-3">
    <label>Status</label>

    <select name="status" class="form-select">

        <option value="Active"
            {{ old('status', $employee->status) == 'Active' ? 'selected' : '' }}>
            Active
        </option>

        <option value="Inactive"
            {{ old('status', $employee->status) == 'Inactive' ? 'selected' : '' }}>
            Inactive
        </option>

        <option value="Resigned"
            {{ old('status', $employee->status) == 'Resigned' ? 'selected' : '' }}>
            Resigned
        </option>

    </select>
</div>


<div class="d-flex gap-3 mt-4">

    <button type="submit" 
        class="btn btn-primary px-4 py-2 rounded-3 shadow-sm action-btn">

        <i class="bi bi-check-circle"></i>
        Update Employee

    </button>


    <a href="/employees" 
        class="btn btn-secondary px-4 py-2 rounded-3 shadow-sm action-btn">

        <i class="bi bi-x-circle"></i>
        Cancel

    </a>

</div>


</form>

</div>

</div>

</div>


<style>

.action-btn {
    transition: all 0.25s ease;
    font-weight: 600;
}

.action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.15);
}

.action-btn:active {
    transform: scale(0.96);
}

</style>


@endsection