@extends('layouts.app')

@section('title', 'Add Department')

@section('content')

<h2>Add Department</h2>

<p class="text-muted">
    Create a new department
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

<form action="{{ route('departments.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">
            Department Name
        </label>

        <input
            type="text"
            name="department_name"
            class="form-control"
            placeholder="Enter department name"
            value="{{ old('department_name') }}"
        >

    </div>

    <button class="btn btn-success">
        Save Department
    </button>

    <a href="{{ route('departments.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection