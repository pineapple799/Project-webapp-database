
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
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

        @php
            $user = Auth::user();
            $currentStatus = strtolower(trim(request('status', '')));
        @endphp

        <div class="dashboard-header">
            <div>

                <h1>My Tasks</h1>
                <p>Review assigned tasks, update their progress, and submit completed work to the team leader for review.</p>
            </div>
        </div>

        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }}  {{ $user->role->Role_name }}</span>
            </div>
        </div>

        {{-- Stat cards --}}
        <div class="task-stats-grid">
            <div class="task-stat-card">
                <div class="task-stat-label">All Assigned Tasks</div>
                <div class="task-stat-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                <div class="task-stat-value">{{ $allTasks->count() }} <span>tasks</span></div>
            </div>

            <div class="task-stat-card">
                <div class="task-stat-label">In Progress</div>
                <div class="task-stat-icon"><i class="fa-solid fa-spinner"></i></div>
                <div class="task-stat-value">{{ $InProgressCount }} <span>tasks</span></div>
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
                <a href="{{ request()->url() }}"
                   class="task-filter-tab {{ $currentStatus === '' ? 'active' : '' }}">
                    All ({{ $allTasks->count() }})
                </a>

                <a href="{{ request()->url() }}?status=In%20Progress"
                   class="task-filter-tab {{ $currentStatus === 'in progress' ? 'active' : '' }}">
                    In Progress ({{ $InProgressCount }})
                </a>

                <a href="{{ request()->url() }}?status=Reject"
                   class="task-filter-tab {{ $currentStatus === 'reject' ? 'active' : '' }}">
                    Reject ({{ $rejectCount }})
                </a>

                <a href="{{ request()->url() }}?status=Submitted"
                   class="task-filter-tab {{ $currentStatus === 'submitted' ? 'active' : '' }}">
                    Submitted ({{ $submittedCount }})
                </a>

                <a href="{{ request()->url() }}?status=Approved"
                   class="task-filter-tab {{ $currentStatus === 'approved' ? 'active' : '' }}">
                    Approved ({{ $approvedCount }})
                </a>
            </div>
        </div>

        {{-- Task list header --}}
        <div class="task-list-header">
            <h3>
                @switch($currentStatus)
                    @case('in progress')
                        In Progress Tasks
                        @break
                    @case('reject')
                        Rejected Tasks
                        @break
                    @case('submitted')
                        Submitted Tasks
                        @break
                    @case('approved')
                        Approved Tasks
                        @break
                    @default
                        All Assigned Tasks
                @endswitch
            </h3>
            <span class="task-list-count">{{ $Tasks->count() }} tasks</span>
        </div>

        {{-- Task cards --}}
        <div class="task-cards-grid">
            @forelse ($Tasks as $TaskAssign)
                @if ($TaskAssign->task)
                    <a href="{{ route('EmpTaskShow', $TaskAssign->task->idTask) }}"
                        class="task-card-full">

                        <span class="task-card-badge">
                            @switch($TaskAssign->submissionStatus)
                                @case('approved')
                                    <i class="fa-solid fa-circle-check"></i> Approved
                                    @break
                                @case('submitted')
                                    <i class="fa-solid fa-hourglass-half"></i> Submitted
                                    @break
                                @case('reject')
                                    <i class="fa-solid fa-rotate-left"></i> Reject
                                    @break
                                @default
                                    <i class="fa-solid fa-spinner"></i> In Progress
                            @endswitch
                        </span>

                        <h4>{{ $TaskAssign->task->NameTask ?? $TaskAssign->task->Task_name ?? 'Untitled Task' }}</h4>
                    </a>
                @endif
            @empty
                <p class="task-card-desc">No tasks found.</p>
            @endforelse
        </div>
    </main>
</body>
</html>
