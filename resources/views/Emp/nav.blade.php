<nav class="emp-nav">
    <h1>Employee</h1>
    <p class="nav-subtitle">Employee Services</p>
    <ul>
        <li>
            <a href="{{ route('EmpDashboard') }}" class="{{ request()->is('attendance') ? 'active' : '' }}">
                <i class="fa-solid fa-clock"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('EmpAttendance') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Attendance
            </a>
        </li>
        <li>
            <a href="{{ route('EmpTask') }}" class="{{ request()->is('tasks') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-list"></i> Tasks
            </a>
        </li>
        <li>
            <a href="{{ route('LeaveSystem') }}" class="{{ request()->routeIs('LeaveSystem') ? 'active' : '' }}">
                <i class="fa-regular fa-calendar-xmark"></i> Leave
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