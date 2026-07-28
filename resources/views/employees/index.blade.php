<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2>Employee List</h2>

        @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>
    @endif


    <a href="/employees/create" class="btn btn-primary mb-3">
        + Add Employee
    </a>

    <table class="table table-bordered table-striped mt-4">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Position</th>
                <th width="180">Actions</th>
            </tr>
        </thead>

        <tbody>

        @foreach($employees as $employee)

            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->employee_id }}</td>
                <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->department }}</td>
                <td>{{ $employee->position }}</td>

                <td>
                    <a href="/employees/{{ $employee->id }}/edit"
                    class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form
                        action="/employees/{{ $employee->id }}"
                        method="POST"
                        class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this employee?')">

                            Delete

                        </button>

                    </form>
                </td>
            </tr>

        @endforeach

        </tbody>

    </table>

</div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>
