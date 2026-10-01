<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nav Bar</title>
    <link rel="stylesheet" href="{{ asset('css/nav.css')  }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav>
        <h1>HR</h1>
        <p>Management Suite</p>
        <ul>
            <li><a href="{{ route('TLDashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('TLAddProject') }}">Add Project</a></li>
            <li><a href="{{ route('TLAssignTask') }}">Assign Task</a></li>
            <li><a href="#">Edit Project</a></li>
            <li><a href="#">Task</a></li>
            <li><a href="#">Leave</a></li>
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