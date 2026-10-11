<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/TL.css') }}">
    <title>My Projects</title>

</head>

<body>
    @include('TeamLeader.nav')
    <main class="main-content">
        <header class="header-section">
            <h1>My Projects</h1>
            <p>View your assigned projects, Status, and progress.</p>
        </header>

        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · Employee</span>
            </div>
        </div>
        
        <section class="stats-container">
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">In Progress</span>
                    <h2 class="stat-value">{{$In_progress_count}}</h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Pending</span>
                    <h2 class="stat-value">{{ $Pending_count }}</h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Completed</span>
                    <h2 class="stat-value">{{ $Completed_count }}</h2>
                </div>
            </div>
        </section>

        <header class="header-section">
            <h1>Details</h1>
        </header>

        <section class="stat-container">
            @forelse($Projects as $project)
                @if ($project->Status == 'In Progress' || $project->Status == 'Pending')
                    <div class="stat-card">
                        <a href="{{ route('TLaddTask', ['idProject' => $project['idProject']]) }}">
                            <h2>{{ $project['Project_name'] }}</h2>
                            <h4>Project ID: {{ $project['idProject'] }}</h4>
                            <p>Description : {{ $project['Description'] }}</p>
                            <h5 class="
                                @if ($project->Status == "Pending")
                                    Pending
                                @elseif($project->Status == "In Progress")
                                    In-progress
                                @else
                                    Completed
                                @endif
                            
                                ">{{ $project['Status'] }}</h5>
                        </a>
                    </div>
                @endif
            @empty
                <h2>No Projects Found</h2>
            @endforelse
        </section>
    </main>
</body>

</html>