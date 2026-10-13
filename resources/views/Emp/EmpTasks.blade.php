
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
        @if (session('success'))
            <div class="flash-message flash-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="flash-message flash-error">
                {{ session('error') }}
            </div>
        @endif

        @php
            $user = Auth::user();
            $currentStatus = strtolower(trim(request('status', '')));

            // รายการ TaskAssignment ทั้งหมด
            $allTasks = $allTasks ?? collect();

            // อ่านสถานะจากตาราง Task เท่านั้น
            $statusOf = function ($assignment) {
                return strtolower(trim((string) ($assignment->task->Status ?? '')));
            };

            // นับจำนวนงาน In Progress
            $InProgressCount = $allTasks->filter(function ($assignment) use ($statusOf) {
                return $statusOf($assignment) === 'in progress';
            })->count();

            // นับจำนวนงาน Submitted
            $submittedCount = $allTasks->filter(function ($assignment) use ($statusOf) {
                return $statusOf($assignment) === 'submitted';
            })->count();

            // นับจำนวนงาน Complete โดยรองรับ Complete และ Completed
            $completeCount = $allTasks->filter(function ($assignment) use ($statusOf) {
                return in_array($statusOf($assignment), ['complete', 'completed'], true);
            })->count();

            // นับจำนวนงาน Reject
            $rejectCount = $allTasks->filter(function ($assignment) use ($statusOf) {
                return in_array($statusOf($assignment), ['reject', 'rejected'], true);
            })->count();

            // กรองรายการงานจาก Task.Status
            $Tasks = $allTasks->filter(function ($assignment) use ($currentStatus, $statusOf) {
                $status = $statusOf($assignment);

                if ($currentStatus === '') {
                    return true;
                }

                return match ($currentStatus) {
                    'in progress' => $status === 'in progress',
                    'submitted' => $status === 'submitted',
                    'complete', 'completed' => in_array($status, ['complete', 'completed'], true),
                    'reject', 'rejected' => in_array($status, ['reject', 'rejected'], true),
                    default => true,
                };
            })->values();
        @endphp

        <!-- Page Header -->
        <div class="dashboard-header">
            <div>
                <h1>My Tasks</h1>
                <p>
                    Review assigned tasks, update their progress,
                    and submit completed work to the team leader for review.
                </p>
            </div>
        </div>

        <!-- User Information -->
        <div class="user-box">
            <div class="user-info">
                <strong>
                    {{ $user->Employee_Fname }} {{ $user->Employee_Lname }}
                </strong>
                <span>
                    {{ $user->idEmployee }} {{ $user->role->Role_name }}
                </span>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="task-stats-grid">
            <div class="task-stat-card">
                <div class="task-stat-label">All Assigned Tasks</div>
                <div class="task-stat-icon">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <div class="task-stat-value">
                    {{ $allTasks->count() }} <span>tasks</span>
                </div>
            </div>

            <div class="task-stat-card">
                <div class="task-stat-label">In Progress</div>
                <div class="task-stat-icon">
                    <i class="fa-solid fa-spinner"></i>
                </div>
                <div class="task-stat-value">
                    {{ $InProgressCount }} <span>tasks</span>
                </div>
            </div>

            <div class="task-stat-card">
                <div class="task-stat-label">Submitted</div>
                <div class="task-stat-icon">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div class="task-stat-value">
                    {{ $submittedCount }} <span>tasks</span>
                </div>
            </div>

            <div class="task-stat-card">
                <div class="task-stat-label">Complete</div>
                <div class="task-stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="task-stat-value">
                    {{ $completeCount }} <span>tasks</span>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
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
                   class="task-filter-tab {{ in_array($currentStatus, ['reject', 'rejected'], true) ? 'active' : '' }}">
                    Reject ({{ $rejectCount }})
                </a>

                <a href="{{ request()->url() }}?status=Submitted"
                   class="task-filter-tab {{ $currentStatus === 'submitted' ? 'active' : '' }}">
                    Submitted ({{ $submittedCount }})
                </a>

                <a href="{{ request()->url() }}?status=Complete"
                   class="task-filter-tab {{ in_array($currentStatus, ['complete', 'completed'], true) ? 'active' : '' }}">
                    Complete ({{ $completeCount }})
                </a>

            </div>
        </div>

        <!-- Task List Header -->
        <div class="task-list-header">
            <h3>
                @switch($currentStatus)
                    @case('in progress')
                        In Progress Tasks
                        @break

                    @case('reject')
                    @case('rejected')
                        Rejected Tasks
                        @break

                    @case('submitted')
                        Submitted Tasks
                        @break

                    @case('complete')
                    @case('completed')
                        Complete Tasks
                        @break

                    @default
                        All Assigned Tasks
                @endswitch
            </h3>

            <span class="task-list-count">
                {{ $Tasks->count() }} tasks
            </span>
        </div>

        <!-- Task Cards -->
        <div class="task-cards-grid">
            @forelse ($Tasks as $TaskAssign)
                @if ($TaskAssign->task)
                    @php
                        $taskStatus = trim((string) ($TaskAssign->task->Status ?? 'Not Submitted'));
                        $normalizedStatus = strtolower($taskStatus);
                    @endphp

                    <a href="{{ route('EmpTaskShow', $TaskAssign->task->idTask) }}"
                       class="task-card-full">

                        <!-- Status from Task table -->
                        <span class="task-card-badge">
                            @switch($normalizedStatus)

                                @case('complete')
                                @case('completed')
                                    <i class="fa-solid fa-circle-check"></i>
                                    Complete
                                    @break

                                @case('submitted')
                                    <i class="fa-solid fa-hourglass-half"></i>
                                    Submitted
                                    @break

                                @case('reject')
                                @case('rejected')
                                    <i class="fa-solid fa-rotate-left"></i>
                                    {{ $taskStatus }}
                                    @break

                                @case('in progress')
                                    <i class="fa-solid fa-spinner"></i>
                                    In Progress
                                    @break

                                @default
                                    <i class="fa-solid fa-circle-info"></i>
                                    {{ $taskStatus }}

                            @endswitch
                        </span>

                        <h4>
                            {{ $TaskAssign->task->NameTask
                                ?? $TaskAssign->task->Task_name
                                ?? 'Untitled Task' }}
                        </h4>
                    </a>
                @endif
            @empty
                <p class="task-card-desc">No tasks found.</p>
            @endforelse

            @if ($Tasks->isNotEmpty() && $Tasks->filter(fn ($assignment) => $assignment->task)->isEmpty())
                <p class="task-card-desc">No tasks found.</p>
            @endif
        </div>
    </main>
</body>
</html>