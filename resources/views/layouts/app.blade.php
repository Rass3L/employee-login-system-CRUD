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



    <style>

    .sidebar-menu li {
        margin-bottom: 8px;
    }
    
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;

        border-radius:12px;
        padding:12px 16px;

        transition:
            background-color .30s ease,
            color .30s ease,
            transform .20s ease,
            box-shadow .30s ease;
    }



    .sidebar-link:hover {
        background:#2f6df6;
        color:white !important;

        transform: translateY(5px);

        box-shadow: 0 8px 20px rgba(37, 99, 235, .25);

    }

    .sidebar-link.active {
        background:#2563eb !important;
        color:white !important;

        box-shadow:0 8px 20px rgba(37,99,235,.35);

    }

    .logout-btn{
        background:#ef4444;
        color:white;
        border:none;
        border-radius:12px;
        padding:12px;
        font-weight:600;
        transition:all .3s ease;
    }

    .logout-btn:hover{
        background:#dc2626;
        color:white;
        transform:translateY(-2px);
        box-shadow:0 10px 25px rgba(239,68,68,.35);
    }

    .logout-btn:active{
        transform:scale(.98);
    }


    </style>
</head>

<body class="bg-light">
    

    <div class="d-flex">

        <!-- Sidebar -->
        <div class="bg-dark text-white p-3 min-vh-100" style="width:250px;">

            <h3 class="mb-4">
                <i class="bi bi-building"></i>
                HRIS
            </h3>

            <ul class="nav flex-column">

                <li class="nav-item mb-2">
                    <a href="/dashboard"
                    class="nav-link sidebar-link {{ request()->is('dashboard') ? 'active bg-primary text-white rounded' : 'text-white' }}">
                        <i class="bi bi-house-door-fill"></i>
                        Dashboard
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/employees" 
                    class="nav-link sidebar-link {{ request()->is('employees*') ? 'active bg-primary text-white rounded' : 'text-white' }}">
                        <i class="bi bi-people-fill"></i>
                        Employees
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('attendance.index') }}"
                    class="nav-link sidebar-link {{ request()->is('attendance*') ? 'active bg-primary text-white rounded' : 'text-white' }}">
                        <i class="bi bi-calendar-check"></i>
                        Attendance
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/departments"
                    class="nav-link sidebar-link {{ request()->is('departments*') ? 'active bg-primary text-white rounded' : 'text-white' }}">
                        <i class="bi bi-building-fill"></i>
                        Departments
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('announcements.index') }}"
                    class="nav-link sidebar-link {{ request()->is('announcements*') ? 'active bg-primary text-white rounded' : 'text-white' }}">
                        <i class="bi bi-megaphone-fill"></i>
                        Announcements
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#"
                    class="nav-link sidebar-link {{ request()->is('messenger*') ? 'active bg-primary text-white rounded' : 'text-white' }}">
                        <i class="bi bi-chat-dots-fill"></i>
                        Messenger
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#"
                        class="nav-link sidebar-link {{ request()->is('notifications*') ? 'active bg-primary text-white rounded' : 'text-white' }}">
                        <i class="bi bi-bell-fill"></i>
                        Notifications
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="#"
                        class="nav-link sidebar-link {{ request()->is('settings*') ? 'active bg-primary text-white rounded' : 'text-white' }}">
                        <i class="bi bi-gear-fill"></i>
                        Settings
                    </a>
                </li>

            </ul>
            <hr class="text-secondary my-4">

            <form action="/logout" method="POST" class="mt-auto">
                @csrf

                <button type="submit" class="logout-btn w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </button>
            
            </form>

        </div>
        

        <!-- Main Content -->
        <div class="flex-grow-1">

            <!-- Top Navbar -->
            <nav class="navbar bg-white shadow-sm px-4 py-3">

                <div class="container-fluid">

                    <!-- Search -->

                    <div class="d-flex align-items-center">

                        <div class="input-group">

                            <span class="input-group-text bg-light border-0">

                                <i class="bi bi-search"></i>

                            </span>

                            <input
                                type="text"
                                class="form-control border-0 bg-light"
                                placeholder="Search anything...">

                        </div>

                    </div>

                    <!-- Right Side -->

                    <div class="d-flex align-items-center gap-4">

                        <i class="bi bi-chat-dots fs-4 text-secondary"></i>

                        <i class="bi bi-bell fs-4 text-secondary"></i>

                        <div class="d-flex align-items-center">

                            <div
                                class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center"
                                style="width:45px;height:45px;">

                                {{ strtoupper(substr(session('employee_name'),0,1)) }}

                            </div>

                            <div class="ms-3">

                                <div class="fw-bold">

                                    {{ session('employee_name') }}

                                </div>

                                <small class="text-success">

                                    ● Online

                                </small>

                            </div>

                        </div>

                    </div>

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
