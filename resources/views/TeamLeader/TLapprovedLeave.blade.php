
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Submissions</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/TL.css') }}">
</head>

<body>

    @include('TeamLeader.nav')

    <main class="main-content">

        <!-- Header -->
        <header class="header-section">
            <h1>Task Submissions</h1>
            <p>Review files and links submitted by your team members.</p>
        </header>

        <!-- User Information -->
        <div class="user-box">
            <div class="user-info">
                <strong>
                    {{ $user->Employee_Fname }}
                    {{ $user->Employee_Lname }}
                </strong>

                <span>
                    {{ $user->idEmployee }}
                    {{ $user->role->Role_name }}
                </span>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Submission Count -->
        <section class="stats-container">
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Submitted Tasks</span>
                    <h2 class="stat-value">
                        {{ $taskSubmissions->count() }}
                    </h2>
                </div>
            </div>
        </section>

        <!-- Submissions Table -->
        <div class="table-card">

            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Task</th>
                        <th>Description</th>
                        <th>Submitted Date</th>
                        <th>Status</th>
                        <th>Submitted Work</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($taskSubmissions as $submission)

                        @php
                            // ดึงข้อมูลพนักงานที่ส่งงาน
                            $employee = \App\Models\Employee::where(
                                'idEmployee',
                                $submission->idEmployee
                            )->first();

                            // ดึงข้อมูลงานจากตาราง Task
                            $task = \App\Models\Task::where(
                                'idTask',
                                $submission->task_id
                            )->first();

                            // รองรับชื่อคอลัมน์ทั้งแบบเก่าและแบบปัจจุบัน
                            $filePath = $submission->file_path
                                ?? $submission->file
                                ?? null;

                            $fileUrl = $submission->URL
                                ?? $submission->file_url
                                ?? null;

                            $description = $submission->Description
                                ?? $submission->submission
                                ?? null;
                        @endphp

                        <tr>

                            <!-- Employee -->
                            <td class="emp-profile">
                                @if ($employee)
                                    {{ $employee->Employee_Fname }}
                                    {{ $employee->Employee_Lname }}

                                    <br>

                                    <small>
                                        {{ $employee->idEmployee }}
                                    </small>
                                @else
                                    Unknown Employee
                                @endif
                            </td>

                            <!-- Task -->
                            <td>
                                @if ($task)
                                    <strong>
                                        {{ $task->NameTask
                                            ?? $task->Task_name
                                            ?? 'Untitled Task' }}
                                    </strong>

                                    <br>

                                    <small>
                                        {{ $task->idTask }}
                                    </small>
                                @else
                                    Task not found
                                @endif
                            </td>

                            <!-- Description -->
                            <td class="text-muted">
                                {{ $description ?: 'No description provided.' }}
                            </td>

                            <!-- Submitted Date -->
                            <td class="text-muted">
                                @if ($submission->submitted_at)
                                    {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <!-- Status -->
                            <td>
                                <span class="task-card-badge">
                                    {{ $submission->status ?? 'Submitted' }}
                                </span>
                            </td>

                            <!-- Open File and URL -->
                            <td class="management-buttons">

                                <!-- Open File -->
                                @if ($filePath)

                                    <a
                                        href="{{ asset('storage/' . ltrim($filePath, '/')) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-approved"
                                        style="display:inline-block; text-decoration:none; margin:3px;"
                                    >
                                        <i class="fa-solid fa-file-arrow-up"></i>
                                        Open File
                                    </a>

                                @else

                                    <button
                                        type="button"
                                        disabled
                                        style="margin:3px; opacity:0.5; cursor:not-allowed;"
                                    >
                                        <i class="fa-solid fa-file"></i>
                                        No File
                                    </button>

                                @endif

                                <!-- Open URL -->
                                @if ($fileUrl)

                                    <a
                                        href="{{ $fileUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-reject"
                                        style="display:inline-block; text-decoration:none; margin:3px;"
                                    >
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        Open Link
                                    </a>

                                @else

                                    <button
                                        type="button"
                                        disabled
                                        style="margin:3px; opacity:0.5; cursor:not-allowed;"
                                    >
                                        <i class="fa-solid fa-link"></i>
                                        No Link
                                    </button>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-muted" style="text-align:center;">
                                No task submissions found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </main>

</body>

</html>
