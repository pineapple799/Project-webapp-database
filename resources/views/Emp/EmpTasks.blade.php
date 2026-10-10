<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/emp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/taskemp.css') }}">
    <title>My Tasks</title>
</head>

<body>
    @include('Emp.nav')
    <main class="emp-main">
        @if(session('success'))
            <div class="flash-message flash-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash-message flash-error">
                {{ session('error') }}
            </div>
        @endif
        
        <div class="dashboard-header">
            <h1>My Tasks</h1>
            <p>Review assigned tasks, update their progress, and submit completed work to the team leader for systematic
                review.</p>
        </div>

        {{-- Stat cards --}}
        <div class="task-stats-grid">
            <div class="task-stat-card">
                <div class="task-stat-label">All tasks under your supervision</div>
                <div class="task-stat-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                <div class="task-stat-value">{{ $Tasks->count() }} <span>tasks</span></div>
            </div>
            <div class="task-stat-card">
                <div class="task-stat-label">In Progress</div>
                <div class="task-stat-icon"><i class="fa-solid fa-spinner"></i></div>
                <div class="task-stat-value">{{ $pendingCount }} <span>tasks</span></div>
            </div>
            <div class="task-stat-card">
                <div class="task-stat-label">Submitted</div>
                <div class="task-stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="task-stat-value">{{ $submittedCount }} <span>tasks</span></div>
            </div>
            <div class="task-stat-card">
                <div class="task-stat-label">Approved</div>
                <div class="task-stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                <div class="task-stat-value">{{ $approvedCount }} <span>tasks</span></div>
            </div>
        </div>

        {{-- Filter tabs --}}
        <div class="task-filter-bar">
            <div class="task-filter-tabs">
                <a href="{{ request()->url() }}" class="task-filter-tab {{ request('status') ? '' : 'active' }}">All</a>
                <a href="?status=Pending"
                    class="task-filter-tab {{ request('status') == 'Pending' ? 'active' : '' }}">In Progress
                    ({{ $pendingCount }})</a>
                <a href="?status=Submitted"
                    class="task-filter-tab {{ request('status') == 'Submitted' ? 'active' : '' }}">Submitted
                    ({{ $submittedCount }})</a>
                <a href="?status=Approved"
                    class="task-filter-tab {{ request('status') == 'Approved' ? 'active' : '' }}">Approved
                    ({{ $approvedCount }})</a>
            </div>
        </div>

        {{-- Task cards --}}
        <div class="task-list-header">
            <h3>All assigned work</h3>
            <span class="task-list-count">{{ $Tasks->count() }} assigned</span>
        </div>

        <div class="task-cards-grid">
            @forelse ($Tasks as $TaskAssign)


                @if ($TaskAssign->task)
                    <a href="{{ route('EmpTaskShow', $TaskAssign->task->idTask) }}"
                    class="task-card-full">

                        <span class="task-card-badge">
                            <i class="fa-solid fa-rotate"></i>
                            {{ $TaskAssign->task->Status === 'Pending'
                                ? 'In Progress'
                                : $TaskAssign->task->Status }}
                        </span>

                        <h4>{{ $TaskAssign->task->NameTask }}</h4>
                    </a>
                @endif

            @empty
                <p class="task-card-desc">No tasks found.</p>
            @endforelse
        </div>
    </main>
</body>

</html>