<nav>
    <h1>Team Leader</h1>
    <p>Responsible for managing the team.</p>

    <ul>

        <li>
            <a href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>

        <li>
            <a href="#"
            class="{{ request()->is('employee*') ? 'active' : '' }}">
                Assign Tasks
            </a>
        </li>

        <li>
            <a href="#"
            class="{{ request()->is('employee*') ? 'active' : '' }}">
                Update Project
            </a>
        </li>

        <li>
            <a href="#"
            class="{{ request()->is('employee*') ? 'active' : '' }}">
                Edit Project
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