<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nav Bar</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/nav.css')  }}">
</head>

<body>
    <nav>
        <h1>HR</h1>
        <p>Management Suite</p>
        <ul>

            <li>
                <a href="{{ route('HrDashboard') }}" class="{{ request()->routeIs('HrDashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('addEmp') }}" class="{{ request()->routeIs('addEmp') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-plus"></i> Add Employee
                </a>
            </li>
            <li>
                <a href="{{ route('HrManagement') }}" class="{{ request()->routeIs('HrManagement') ? 'active' : '' }}">
                    <i class="fa-solid fa-envelope-open-text"></i> Leave Request
                </a>
            </li>
            <li>
                <a href="{{ route('HrEditDashboard') }}"
                    class="{{ request()->routeIs('HrEditDashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-pen"></i> Edit Employee
                </a>
            </li>
            <li>
                <a href="{{ route('HRattendance') }}" class="{{ request()->routeIs('HRattendance') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock"></i> Attendance
                </a>
            </li>

            <!-- <li><a href="{{ route('HrDashboard') }}">Dashboard</a></li>
            <li><a href="{{route('addEmp')}}">Add Employee</a></li>
            <li><a href="{{ route('HrManagement') }}">Leave Request</a></li>
            <li><a href="{{ route('HrEditDashboard') }}">Edit Employee</a></li>
            <li><a href="{{ route('HRattendance') }}">Attendance</a></li> -->
        </ul>
        <div class="logout-container">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>
</body>

</html>