<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/resource-status.css') }}">
</head>
<body>
    @include('MD.nav')
    <main class="main">
        <div class="topbar">
            <div class="crumb">
                {{ auth()->user()->department->Department_name ?? 'Department' }}/ Teams / Details
            </div>
            <div class="user">
                {{ auth()->user()->Employee_Fname ?? '' }}
                {{ auth()->user()->Employee_Lname ?? '' }}
            </div>
        </div>
        <div class="page-title">
            <h2>{{ $team->TeamName }}</h2>
            <p>Team details and team members.</p>
        </div>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        <div class="team-detail-actions">
            <a class="btn" href="{{ route('MDTeamEdit', $team->idTeam) }}">Edit Team</a>
            <form method="POST" action="{{ route('MDTeamDelete', $team->idTeam) }}" onsubmit="return confirm('Delete this team? Its member and project links will also be removed from active lists.')">
                @csrf
                @method('DELETE')
                <button class="team-action team-action-delete" type="submit">Delete Team</button>
            </form>
        </div>
        <div class="cards">
            <div class="card">
                <div class="label">TEAM ID</div>
                <div class="value">{{ $team->idTeam }}</div>
                <div class="small">Team identifier</div>
            </div>
            <div class="card">
                <div class="label">TEAM LEADER</div>
                <div class="value">{{ $team->leader->Employee_Fname ?? '-' }}{{ $team->leader->Employee_Lname ?? '' }}</div>
                <div class="small">Team leader</div>
            </div>
            <div class="card">
                <div class="label">MEMBERS</div>
                <div class="value">{{ $team->members->count() }}</div>
                <div class="small">Team members</div>
            </div>
            <div class="card">
                <div class="label">PROJECTS</div>
                <div class="value">{{ $team->projectTeams->count() }}</div>
                <div class="small">Assigned projects</div>
            </div>
        </div>
        <div class="table-box">
            <div class="detail-card-content">
                <div class="section-title">Team Members</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>EMPLOYEE</th>
                        <th>EMPLOYEE ID</th>
                        <th>EMAIL</th>
                        <th>PHONE</th>
                        <th>ROLE</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($team->members as $member)
                        <tr>
                            <td> {{ $member->employee->Employee_Fname ?? '-' }} {{ $member->employee->Employee_Lname ?? '' }}</td>
                            <td>{{ $member->employee->idEmployee ?? '-' }}</td>
                            <td>{{ $member->employee->email ?? '-' }}</td>
                            <td>{{ $member->employee->phone ?? '-' }}</td>
                            <td>
                                @if ($member->Is_primary)
                                    <x-resource-status status="Team Leader" />
                                @else
                                    <x-resource-status status="Member" />
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">No team members found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <br>
        <div class="table-box">
            <div class="detail-card-content">
                <div class="section-title">Team Projects</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>PROJECT</th>
                        <th>STATUS</th>
                        <th>TYPE</th>
                        <th>DEADLINE</th>
                        <th>RESPONSIBILITY</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($team->projectTeams as $projectTeam)
                        <tr>
                            <td>{{ $projectTeam->project->Project_name ?? '-' }}</td>
                            <td>
                                <x-resource-status :status="$projectTeam->project->Status ?? 'In Progress'" />
                            </td>
                            <td>-</td>
                            <td>{{ $projectTeam->deadline_display }}</td>
                            <td>{{ $projectTeam->Responsibility_type ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">No projects assigned to this team.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="form-actions">
            <a href="{{ route('MDTeam') }}" class="btn gray">Back to Teams</a>
        </div>
    </main>
</body>
</html>
