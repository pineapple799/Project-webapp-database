<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nav Bar</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>

<body>
    <nav>
        <h1>TeamLeader</h1>
        <p>Management Suite</p>
        <ul>
            <li>
                <a href="{{ route('TLDashboard') }}" class="{{ request()->routeIs('TLDashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('TLmyProject') }}" class="{{ request()->routeIs('TLmyProject') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-open"></i> My Projects
                </a>
            </li>
            <li>
                <a href="{{ route('TLassignTask') }}" class="{{ request()->routeIs('TLassignTask', 'TLassignToEmp', 'TLassign_store') ? 'active' : '' }}">
                    <i class="fa-solid fa-list-check"></i> Task Assignment
                </a>
            </li>
            <li>
                <a href="{{ route('TLapprovedTask') }}" class="{{ request()->routeIs('TLapprovedTask') ? 'active' : '' }}">
                    <i class="fa-solid fa-circle-check"></i> Task Review
                </a>
            </li>
            <li>
                <a href="{{ route('TLattendance') }}" class="{{ request()->routeIs('TLattendance') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-clock"></i> Attendance
                </a>
            </li>
            <li>
                <a href="{{ route('TLLeaveSystem') }}" class="{{ request()->routeIs('TLLeaveSystem') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-days"></i> Leave Requests
                </a>
            </li>
            <li>
                <a href="{{ route('TLManagement') }}" class="{{ request()->routeIs('TLManagement') ? 'active' : '' }}">
                    <i class="fa-solid fa-users-gear"></i>Leave Management
                </a>
            </li>
        </ul>
        <div class="logout-container">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </nav>
</body>

</html>