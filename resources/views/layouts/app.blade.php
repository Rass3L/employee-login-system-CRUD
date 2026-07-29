<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">
    

    <div class="d-flex">

        <!-- Sidebar -->
        <div class="bg-dark text-white p-3 vh-100" style="width:250px;">

            <h3 class="mb-4">
                <i class="bi bi-building"></i>
                HRIS
            </h3>

            <ul class="nav flex-column">

                <li class="nav-item mb-2">
                    <a href="/dashboard" class="nav-link text-white">
                        <i class="bi bi-house-door-fill"></i>
                        Dashboard
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/employees" class="nav-link text-white">
                        <i class="bi bi-people-fill"></i>
                        Employees
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/departments" class="nav-link text-white">
                        <i class="bi bi-building-fill"></i>
                        Departments
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link text-white">
                        <i class="bi bi-calendar-check"></i>
                        Attendance
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link text-white">
                        <i class="bi bi-cash-stack"></i>
                        Payroll
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link text-white">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        Reports
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#" class="nav-link text-white">
                        <i class="bi bi-gear-fill"></i>
                        Settings
                    </a>
                </li>

            </ul>
            <hr class="text-secondary my-4">

            <form action="/logout" method="POST">
                @csrf

                <button class="btn btn-danger">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            
            </form>

            </div>

        <!-- Main Content -->
        <div class="flex-grow-1">

            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">

                <div class="container-fluid">

                    <span class="navbar-brand">
                        Welcome,
                        <strong>{{ session('employee_name') }}</strong>
                    </span>

                </div>

            </nav>

            <div class="container mt-4">
                @yield('content')
            </div>

        </div>

    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
