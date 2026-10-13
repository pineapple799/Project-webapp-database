<nav>
    <h1>HR</h1>
    <p>Management Suite</p>

    <ul>
        <li>
            <a href="{{ route('HrDashboard') }}"
            class="{{ request()->routeIs('HrDashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('EmployeeEmployeeLeaveHistory') }}"
            class="{{ request()->routeIs('EmployeeEmployeeLeaveHistory') ? 'active' : '' }}">
                Leave Request
            </a>
        </li>

        <li>
            <a href="#"
            class="{{ request()->is('employee*') ? 'active' : '' }}">
                Add Employee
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