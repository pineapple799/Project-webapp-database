<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<nav class="emp-nav">
    <h1>Employee</h1>
    <p class="nav-subtitle">Employee Services</p>
    <ul>
        <li>
            <a href="{{ route('EmpDashboard') }}" class="{{ request()->is('EmpDashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-clock"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('EmpAttendance') }}" class="{{ request()->is('EmpAttendance') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Attendance
            </a>
        </li>
        <li>
            <a href="{{ route('EmpTask') }}" class="{{ request()->is('EmpTask') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-list"></i> Tasks
            </a>
        </li>
        <li>
            <a href="{{ route('LeaveSystem') }}" class="{{ request()->routeIs('LeaveSystem') ? 'active' : '' }}">
                <i class="fa-regular fa-calendar-xmark"></i> Leave
            </a>
        </li>
        <li>
            <a href="{{ route('EmpTaskDetail') }}" class="{{ request()->routeIs('EmpTaskDetail') ? 'active' : '' }}">
                <i class="fa-regular fa-calendar-xmark"></i> Tasks
            </a>
        </li>
    </ul>
    <div class="logout-container">
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>
</nav>