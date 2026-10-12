<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="{{ asset('css/TL.css') }}">
    <title>Assign Task</title>

</head>

<body>
    
    @include('TeamLeader.nav')
    <main class="main-content">
        <header class="header-section">
            <h1>Assign Task</h1>
            <p>Create and assign new tasks to maintain a balanced workload across your team.</p>
        </header>

        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · {{ $user->role->Role_name }}</span>
            </div>
        </div>

        @if (session("success"))    
            <div class="flash-success">
                {{session("success")}}
            </div>
        @elseif (session("error"))
            <div class="flash-error">
                {{session("error")}}
            </div>
        @endif


        <section class="stat-container">
            @forelse($Projects as $project)
                @if ($project->Status == 'In Progress' || $project->Status == 'Pending')
                    <div class="stat-card">
                        <a href="{{ route('TLassignToEmp', ['idProject' => $project['idProject']]) }}">
                            <h2>{{ $project['Project_name'] }}</h2>
                            <h4>Project ID: {{ $project['idProject'] }}</h4>
                            <p>Description : {{ $project['Description'] }}</p>
                            <p>Deadline : {{ $project['Deadline'] }}</p>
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