@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')

<h2>Edit Department</h2>

<p class="text-muted">
    Update department information
</p>

<hr>

@if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<form action="{{ route('departments.update', $department->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">
            Department Name
        </label>

        <input
            type="text"
            name="department_name"
            class="form-control"
            value="{{ old('department_name', $department->department_name) }}"
        >

    </div>

    <button class="btn btn-success">
        Update Department
    </button>

    <a href="{{ route('departments.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection