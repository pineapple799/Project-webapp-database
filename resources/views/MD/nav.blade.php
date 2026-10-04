<nav class="sidebar">
    <div class="brand">
        <h1>Department<br>Manager</h1>
        <p>Management Suite</p>
    </div>

    <div class="menu"> 
        <a href="{{ route('MDashboard') }}" class="active"> Dashboard </a> 
        <a href="{{ route('MDEmployee') }}">Employee </a>
        <a href="{{ route('MDTeam') }}">Team </a>
        <a href="{{ route('MDProject') }}">Project </a> 
        <a href="{{ route('MDLeave') }}">Leave Request </a> </div>

    <div class="logout-box">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>
