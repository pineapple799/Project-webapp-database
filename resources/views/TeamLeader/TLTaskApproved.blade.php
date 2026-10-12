<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TL Task Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/TL.css') }}">
</head>

<body>
    @include('TeamLeader.nav')
    <main class="main-content">
        <header class="header-section">
            <h1>TL Task Management</h1>
            <p>Review and manage task submissions from your team.</p>
        </header>

        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · {{ $user->role->Role_name }}</span>
            </div>
        </div>

        @if (session('success'))
            <div class="flash-message flash-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash-message flash-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash-message flash-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="table-card">
            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Task Name</th>
                        <th>Employee</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                        <th>Submitted File / URL</th>
                        <th>Management</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($taskSubmissions as $submission)
                        @php
                            $task = $submission->task;
                            $employee = $submission->employee;
                            $taskName = $task?->Task_name ?? $task?->NameTask ?? $task?->name ?? $submission->task_id;
                            $employeeName = $employee ? trim(($employee->Employee_Fname ?? '') . ' ' . ($employee->Employee_Lname ?? '')) : $submission->user_id;
                            $status = strtolower(str_replace(' ', '_', $submission->status ?? 'submitted'));
                            $rejectModalId = 'rejectModal' . $submission->getKey();
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $taskName }}</strong><br>
                                <small class="text-muted">{{ $submission->task_id }}</small>
                            </td>
                            <td>
                                <div class="emp-name">{{ $employeeName }}</div>
                                <small class="text-muted">{{ $submission->user_id }}</small>
                            </td>
                            <td>
                                <div class="submission-description">
                                    {{ \Illuminate\Support\Str::limit($submission->submission ?? '-', 80) }}</div>
                            </td>
                            <td>
                                <span
                                    class="submission-status {{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                            </td>
                            <td>
                                {{ $submission->submitted_at ? \Carbon\Carbon::parse($submission->submitted_at)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td>
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    @if ($submission->file)
                                        <a href="{{ asset('storage/' . ltrim($submission->file, '/')) }}" class="view-more-btn"
                                            target="_blank" rel="noopener noreferrer">View File</a>
                                    @endif
                                    @if ($submission->file_url)
                                        <a href="{{ $submission->file_url }}" class="view-more-btn" target="_blank"
                                            rel="noopener noreferrer">Open URL</a>
                                    @endif
                                    @if (!$submission->file && !$submission->file_url)
                                        <a href="{{ route('TLTaskSubmissionDetail', ['id' => $submission->getKey()]) }}"
                                            class="view-more-btn">View More</a>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if (strtolower($submission->status ?? '') === 'submitted')
                                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                        <form action="{{ route('TLTaskSubmissionApproved', ['id' => $submission->getKey()]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to approve this task submission?')">
                                            @csrf
                                            <button type="submit" class="btn-approved">Approved</button>
                                        </form>
                                        <button type="button" class="btn-reject"
                                            onclick="document.getElementById('{{ $rejectModalId }}').showModal()">Reject</button>
                                    </div>

                                    <dialog id="{{ $rejectModalId }}">
                                        <form action="{{ route('TLTaskSubmissionReject', ['id' => $submission->getKey()]) }}"
                                            method="POST">
                                            @csrf
                                            <h3>Reject Task Submission</h3>
                                            <p>Please provide a reason for rejecting this submission.</p>
                                            <textarea name="reject_reason" rows="4" maxlength="500" required
                                                placeholder="Enter rejection reason...">{{ old('reject_reason') }}</textarea>
                                            @error('reject_reason')
                                                <p class="flash-message flash-error">{{ $message }}</p>
                                            @enderror
                                            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:12px;">
                                                <button type="button"
                                                    onclick="document.getElementById('{{ $rejectModalId }}').close()">Cancel</button>
                                                <button type="submit" class="btn-reject">Confirm Reject</button>
                                            </div>
                                        </form>
                                    </dialog>
                                @else
                                    <span class="text-muted">Reviewed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="submission-empty">No task submissions from your team yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>