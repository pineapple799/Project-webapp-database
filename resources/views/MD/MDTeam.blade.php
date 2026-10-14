<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/resource-status.css') }}">
</head>
<body>
@include('MD.nav')
<main class="main">
    <div class="topbar">
        <div class="crumb">{{ auth()->user()->department->Department_name ?? 'Department' }} / Dashboard</div>
        <div class="user">{{ auth()->user()->Employee_Fname ?? '' }}  {{ auth()->user()->Employee_Lname ?? '' }}</div>
    </div>
    <div class="page-title"><h2>Team</h2><p>Overview and structure of teams under your department.</p></div>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    <div class="cards">
        <div class="card"><div class="label">Total Teams</div><div class="value">{{ $totalteam }}</div></div>
        <div class="card"><div class="label">Total Members</div><div class="value">{{ $totalMembers }}</div></div>
        <div class="card"><div class="label">Active Projects</div><div class="value">{{ $totalProject }}</div></div>
        <div class="card"><div class="label">Team Leaders</div><div class="value">{{ $totalLeaders }}</div></div>
    </div>
    <form class="toolbar" method="GET">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search Team ID, Name, or Lead...">
        <button class="btn" type="submit">Search</button>
        <a class="btn" href="{{ route('MDCreateTeam') }}">+ Add Team</a>
    </form>
    <div class="table-box">
        <table class="team-table">
            <thead><tr><th>TEAM NAME</th><th>LEAD</th><th>MEMBERS</th><th>ACTIVE PROJECTS</th><th>STATUS</th><th>ACTION</th></tr></thead>
            <tbody>
            @forelse($teams as $team)
                <tr>
                    <td><strong>{{ $team->TeamName }}</strong><br><span class="link">{{ $team->idTeam }}</span></td>
                    <td>{{ $team->leader->Employee_Fname ?? '-' }} {{ $team->leader->Employee_Lname ?? '' }}</td>
                    <td>{{ $team->members_count }} members</td>
                    <td>{{ $team->project_teams_count }} projects</td>
                    <td><x-resource-status status="Active" /></td>
                    <td>
                        <div class="team-actions">
                            <a class="team-action team-action-edit" href="{{ route('MDTeamEdit', $team->idTeam) }}">Edit</a>
                            <a class="team-action team-action-details" href="{{ route('MDTeamDetail', $team->idTeam) }}">View Details</a>
                            <form method="POST" action="{{ route('MDTeamDelete', $team->idTeam) }}" onsubmit="return confirm('Delete this team? Its member and project links will also be removed from active lists.')">
                                @csrf
                                @method('DELETE')
                                <button class="team-action team-action-delete" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty">No teams found</div></td></tr>
            @endforelse
            </tbody>
        </table>
        @if($teams instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="pagination">{{ $teams->withQueryString()->links() }}</div>
        @endif
    </div>
</main>
</body>
</html>
