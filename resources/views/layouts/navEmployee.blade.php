<nav>
    <h1>Employee</h1>
    <p>Employee Services</p>

    <ul>
        <li>
            <a href="{{ route('attendance.clockIn') }}"
            class="{{ request()->routeIs('attendance') ? 'active' : '' }}">
                Attendance
            </a>
        </li>

        <li>
            <a href="{{ route('EmpDashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>

        <li>
            <a href="#"
            class="{{ request()->is('employee*') ? 'active' : '' }}">
                Tasks
            </a>
        </li>

        <li>
            <a href="{{ route('HrEmployeeLeaveHistory') }}"
            class="{{ request()->routeIs('HrEmployeeLeaveHistory') ? 'active' : '' }}">
                Leave
            </a>
        </li>

    </ul>

    <div class="logout-container">
        <a href="#" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>
    </div>
</nav>