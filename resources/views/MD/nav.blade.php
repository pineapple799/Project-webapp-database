<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<nav class="sidebar">
    <div class="brand">
        <h1>Department<br>Manager</h1>
        <p>Management Suite</p>
    </div>

    <div class="menu">
        <a href="{{ route('MDashboard') }}">Dashboard</a>
        <a href="{{ route('MDEmployee') }}">Employee</a>
        <a href="{{ route('MDTeam') }}">Team</a>
        <a href="{{ route('MDProject') }}">Project</a>
        <a href="{{ route('MDAttendance') }}">Attendance</a>
        <a href="{{ route('MDLeave') }}">Leave</a>
        <a href="{{ route('MDLeaveApprovals') }}">Leave Approvals</a>
    </div>

    <div class="logout-box">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>
