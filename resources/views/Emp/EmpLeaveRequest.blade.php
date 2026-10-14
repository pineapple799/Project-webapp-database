<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/emp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/EmployeeTimeAttendanceSystem.css') }}">
</head>
<body>
    @include('Emp.nav')

    <main class="emp-main">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div class="alert alert-success">
                {{ session('error') }}
            </div>
        @endif

        <h1>Leave Management System</h1>
        <p class="subtitle">Manage your leaves and view history</p>

        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }}  {{ $user->role->Role_name }}</span>
            </div>
        </div>
        <div class="leave-grid">

            @if ($errors->any())
                <div style="color:#dc2626; margin-bottom:12px;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            {{-- Leave Request Form --}}
            <div class="leave-card">
                <h2>Leave Request Form</h2>
                <form action="{{ route('leave.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @php
                        $leaveTypeLabels = [
                            'L01' => 'Annual Leave',
                            'L02' => 'Sick Leave',
                            'L03' => 'Personal Leave',
                            'L04' => 'Maternity Leave',
                            'L05' => 'Ordination Leave',
                        ];
                    @endphp
                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" required>
                        </div>
                        <div class="form-group">
                            <label>To Date</label>
                            <input type="date" name="end_date">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label>Reason</label>
                        <textarea name="reason" placeholder="Please specify your reason..." required></textarea>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="leave_type">Leave Type</label>
                        <select name="type_Leave_idtype_Leave" id="leave_type" class="select-button" required>
                            <option value="" disabled selected>Select leave type</option>
                            @foreach ($leaveTypes as $type)
                                <option value="{{ $type->idtype_Leave }}">
                                    {{ $leaveTypeLabels[$type->idtype_Leave] ?? $type->Type_Leave_Name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="leave_document">Leave Document (PDF only)</label>
                        <input
                            type="file"
                            name="leave_document"
                            id="leave_document"
                            accept=".pdf"
                        >
                        <small>PDF format only (maximum 20 MB)</small>
                    </div>

                    <button type="submit" class="btn-submit">Submit Request</button>
                </form>
            </div>

            {{-- Leave History --}}
            <div class="leave-card">
                <h2>Leave History</h2>
                <table class="leave-history-table">
                    <thead>
                        <tr>
                            <th>Leave Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($LeaveRequests as $LeaveRequest)
                        <tr>
                            <td class="leave-date">
                                {{ \Carbon\Carbon::parse($LeaveRequest->start_date)->format('d M Y') }}
                                @if ($LeaveRequest->end_date)
                                    - {{ \Carbon\Carbon::parse($LeaveRequest->end_date)->format('d M Y') }}
                                @endif
                            </td>
                            <td>{{ $LeaveRequest->reason }}</td>
                            <td>
                                @if ($LeaveRequest->Status === 'Approved')
                                    <span class="leave-Status leave-Status-approved"><i class="fa-solid fa-circle-check"></i> Approved</span>
                                @elseif ($LeaveRequest->Status === 'Rejected')
                                    <span class="leave-Status leave-Status-rejected"><i class="fa-solid fa-circle-xmark"></i> Rejected</span>
                                @else
                                    <span class="leave-Status leave-Status-pending"><i class="fa-solid fa-circle-exclamation"></i> Pending</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-muted">No leave requests yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <a class="history-link" href="{{ route('EmployeeEmployeeLeaveHistory') }}">
                        View All History →
                </a>
            </div>

        </div>
    </main>
</body>
</html>