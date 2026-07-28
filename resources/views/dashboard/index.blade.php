<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2>Employee Dashboard</h2>

    <h5 class="mt-3">
        Welcome,
        <strong>{{ session('employee_name') }}</strong> 👋
    </h5>

    <hr>

    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Employees</h5>
                    <h2>10</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Departments</h5>
                    <h2>4</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Attendance</h5>
                    <h2>Today</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-5">

        <form action="/logout" method="POST">
            @csrf

            <button class="btn btn-danger">
                Logout
            </button>

        </form>

    </div>

</div>

</body>
</html> 