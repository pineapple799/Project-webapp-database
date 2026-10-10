<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>
<body>
@include('MD.nav')
<main class="main">
    <div class="topbar">
        <div class="crumb">{{ auth()->user()->department->Department_name ?? 'Department' }} / Dashboard</div>
        <div class="user">{{ auth()->user()->Employee_Fname ?? '' }}  {{ auth()->user()->Employee_Lname ?? '' }}</div>
    </div>
    <div class="page-title"><h2>Projects</h2><p>Overview and tracking of all active projects under your department.</p></div>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="cards">
        <div class="card"><div class="label">Total Projects</div><div class="value">{{ $totalProject }}</div></div>
        <div class="card"><div class="label">In Progress</div><div class="value">{{ $inProgress }}</div></div>
        <div class="card"><div class="label">Under Review / Due</div><div class="value">{{ $underReview }}</div></div>
        <div class="card"><div class="label">Completed</div><div class="value">{{ $completed }}</div></div>
    </div>

    <form
    action="{{ route('MDProject') }}"
    method="GET"
    class="toolbar"
>

    <input
        type="text"
        name="search"
        value="{{ $search }}"
        placeholder="Search Project Name, Code or Lead..."
    >

    <select name="Status">
        
        <option value="">
            All Status
        </option>

        <option
            value="In Progress"
            {{ $status == 'In Progress' ? 'selected' : '' }}
        >
            In Progress
        </option>

        <option
            value="Review"
            {{ $status == 'Review' ? 'selected' : '' }}
        >
            Review
        </option>

        <option
            value="Completed"
            {{ $status == 'Completed' ? 'selected' : '' }}
        >
            Completed
        </option>

    </select>
    <button
    type="submit"
    class="btn"
    >
    Search
</button>

    <a
        href="{{ route('MDCreateProject') }}"
        class="btn"
    >
        + Add Project
    </a>

</form>

    <div class="table-box">
        <table>
            <thead><tr><th>PROJECT</th><th>CODE</th><th>RESPONSIBLE</th><th>TEAM</th><th>DEADLINE</th><th>STATUS</th><th>ACTION</th></tr></thead>
            <tbody>
            @forelse($projects as $project)
                <tr>
                    <td><strong>{{ $project->Project_name }}</strong></td>
                    <td>{{ $project->idProject }}</td>
                    <td>{{ $project->responsible->Employee_Fname ?? '-' }} {{ $project->responsible->Employee_Lname ?? '' }}</td>
                    <td>{{ $project->projectTeams->pluck('team.TeamName')->filter()->join(', ') ?: '-' }}</td>
                    <td>{{ $project->deadline_display }}</td>
                    <td><span class="status {{ $project->Status === 'Completed' ? 'green' : ($project->Status === 'Review' ? 'yellow' : 'blue') }}">{{ $project->Status ?? 'In Progress' }}</span></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <a class="link" href="{{ route('MDProjectDetail', $project->idProject) }}">View Details</a>
                            <form method="POST" action="{{ route('MDProjectDelete', $project->idProject) }}" onsubmit="return confirm('Delete this project and its related team and task records?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link" style="border:0;background:none;color:#c54a4a;cursor:pointer;padding:0;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty">No projects found</div></td></tr>
            @endforelse
            </tbody>
        </table>
        @if($projects instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="pagination">{{ $projects->withQueryString()->links() }}</div>
        @endif
    </div>
</main>
</body>
</html>
