@extends('layouts.app')

@section('title', 'Departments')

@section('content')

<h2>Departments</h2>

<p class="text-muted">
    Manage all company departments
</p>

<hr>

<a href="{{ route('departments.create') }}" class="btn btn-primary mb-3">
    <i class="bi bi-plus-circle"></i>
    Add Department
</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-hover">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Department Name</th>
            <th width="180">Actions</th>
        </tr>
    </thead>

    <tbody>

        @forelse($departments as $department)

            <tr>

                <td>{{ $department->id }}</td>

                <td>{{ $department->department_name }}</td>

                <td>

                    <a href="{{ route('departments.edit', $department->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('departments.destroy', $department->id) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="3" class="text-center">
                    No departments found.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

@endsection     