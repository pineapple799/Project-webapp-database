<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">

<nav class="sidebar">
    <div class="brand">
        <h1>Department<br>Manager</h1>
        <p>Management Suite</p>
    </div>

    <div class="menu">
        <a href="{{ route('MDashboard') }}"
        class="{{ request()->routeIs('MDashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('MDAttendance') }}"
        class="{{ request()->routeIs('MDAttendance') ? 'active' : '' }}">
            <i class="fa-solid fa-clock"></i>
            <span>Attendance</span>
        </a>

        <a href="{{ route('MDLeave') }}"
        class="{{ request()->routeIs('MDLeave') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-days"></i>
            <span>Leave</span>
        </a>

        <a href="{{ route('MDLeaveApprovals') }}"
        class="{{ request()->routeIs('MDLeaveApprovals') ? 'active' : '' }}">
            <i class="fa-solid fa-clipboard-check"></i>
            <span>Leave Approvals</span>
        </a>

        <a href="{{ route('MDEmployee') }}"
        class="{{ request()->routeIs('MDEmployee') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i>
            <span>Employee</span>
        </a>

        <a href="{{ route('MDTeam') }}"
        class="{{ request()->routeIs('MDTeam') ? 'active' : '' }}">
            <i class="fa-solid fa-people-group"></i>
            <span>Team</span>
        </a>

        <a href="{{ route('MDProject') }}"
        class="{{ request()->routeIs('MDProject') ? 'active' : '' }}">
            <i class="fa-solid fa-folder-open"></i>
            <span>Project</span>
        </a>

    </div>

    <div class="logout-box">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</nav>