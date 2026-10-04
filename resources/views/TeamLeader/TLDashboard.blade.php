<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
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
        
        @if (session("success"))    
            <div class="flash-success">
                {{session("success")}}
            </div>
        @elseif (session("error"))
            <div class="flash-error">
                {{session("error")}}
            </div>
        @endif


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
                                    @if (!$attendance)
                                        <span class="status-badge status-leave">No Data</span>
                                    @elseif ($attendance->check_in >= '09:00:00')
                                        <span class="status-badge status-late">Late</span>
                                    @else
                                        <span class="status-badge status-ontime">On-Time</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center;">ไม่มีข้อมูล</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="section-title">
            <h2>Project Process</h2>
        </div>

        <section class="stat-container">
            @forelse($Projects as $project)
                <div class="stat-card project-card">
                    <div class="project-header">
                        <h2>{{ $project['Project_name'] }}</h2>
                        @if ($project['status'] === 'Completed')
                            <span class="project-status status-completed">
                                {{ $project['status'] }}
                            </span>
                        @elseif ($project['status'] === 'In Progress')
                            <span class="project-status status-progress">
                                {{ $project['status'] }}
                            </span>
                        @else
                            <span class="project-status status-pending">
                                {{ $project['status'] }}
                            </span>
                        @endif
                    </div>
                    <div class="project-details">
                        <p><strong>Project ID:</strong>{{ $project['idProject'] }}</p>
                        <p><strong>Description:</strong>{{ $project['Description'] }}</p>
                    </div>

                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width:{{ $project->progress }};"
                            aria-valuenow="{{ $project->progress }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $project->progress }}%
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