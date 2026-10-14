<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/TL.css') }}">
    <title>Team Leader Dashboard</title>
</head>

<body>
    @include('TeamLeader.nav')
    <main class="main-content">
        <header class="header-section">
            <h1>Team Leader Dashboard</h1>
            <h2>Attendance Overview</h2>
        </header>
        
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }}  {{ $user->role->Role_name }}</span>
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

        <form method="GET" class="filter-card">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <select class="filter-select" name="Team" onchange="this.form.submit()">
                @foreach ($Teams as $t)
                    <option value="{{ $t->idTeam }}" @selected($Team == $t->idTeam)>{{ $t->idTeam }}</option>
                @endforeach
            </select>
        </form>

        <section class="stats-container">
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">All Members</span>
                    <h2 class="stat-value">{{ $member_all_count }}</h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">On-Time Today</span>
                    <h2 class="stat-value">{{ $member_today_count }}</h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Total Late</span>
                    <h2 class="stat-value">{{ $member_late_count }}</h2>
                </div>
            </div>
        </section>
        <section>
            <div class="section-title">
                <h2>Current Team Status</h2>
            </div>
            <div class="table-card">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members_today as $member)
                            @php
                                $attendance = $member->employee->attendances->first();
                            @endphp
                            <tr>
                                <td class="emp-profile">
                                    {{ $member->employee->Employee_Fname }}
                                    {{ $member->employee->Employee_Lname }}
                                </td>
                                <td>
                                    {{ $attendance?->Date ? \Carbon\Carbon::parse($attendance->Date)->format('d M Y') : '-' }}
                                </td>
                                <td class="time-text">
                                    {{ $attendance?->check_in ?? '-' }}
                                </td>
                                <td class="time-text">
                                    {{ $attendance?->check_out ?? '-' }}
                                </td>
                                <td>
                                    @if (!$attendance || !$attendance->check_in)
                                        <span class="Status-badge Status-leave">No Data</span>
                                    @elseif ($attendance->check_in > '09:00:00')
                                        <span class="Status-badge Status-late">Late</span>
                                    @else
                                        <span class="Status-badge Status-ontime">On-Time</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center;">No attendance today</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="section-title">
            <h2>Project Process</h2>
        </div>

        <form method="GET" class="filter-card">
            <input type="hidden" name="Team" value="{{ $Team }}">
            <select class="filter-select" name="status" onchange="this.form.submit()">
                <option value="All">All</option>
                <option value="In Progress" @selected(request('status') == 'In Progress')>In Progress</option>
                <option value="Completed" @selected(request('status') == 'Completed')>Completed</option>
            </select>
        </form>
        
        <section class="stat-container">
            @forelse($Projects as $project)
                <div class="stat-card project-card">
                    <div class="project-header">
                        <h2>{{ $project['Project_name'] }}</h2>
                        @if ($project['Status'] === 'Completed')
                            <span class="project-Status Status-completed">
                                {{ $project['Status'] }}
                            </span>
                        @elseif ($project['Status'] === 'In Progress')
                            <span class="project-Status Status-progress">
                                {{ $project['Status'] }}
                            </span>
                        @else
                            <span class="project-Status Status-pending">
                                {{ $project['Status'] }}
                            </span>
                        @endif
                    </div>
                    <div class="project-details">
                        <p><strong>Project ID:</strong>{{ $project['idProject'] }}</p>
                        <p><strong>Description:</strong>{{ $project['Description'] }}</p>
                        <p><strong>Deadline:</strong>{{ $project['Deadline'] }}</p>
                    </div>

                    @php
                        $totalWeight = $project->tasks->sum('Weight');
                        $completedWeight = $project->tasks->where('Status', 'Completed')->sum('Weight');
                        $progress = $totalWeight > 0 ? round(($completedWeight / $totalWeight) * 100, 2): 0;
                    @endphp

                    <div class="progress">
                        
                        <div class="progress-bar" role="progressbar" style="width:{{ $progress }}%;"
                            aria-valuenow="{{  $progress }}%" aria-valuemin="0" aria-valuemax="100">
                            {{  $progress }}%
                        </div>
                    </div>
                </div>
            @empty
                <h2>No Projects Found</h2>
            @endforelse
        </section>
    </main>
</body>

</html>