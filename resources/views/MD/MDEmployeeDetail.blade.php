<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/attendance-status.css') }}">
</head>
<body>
@include('MD.nav')
<main class="main">
    <div class="topbar">
        <div class="crumb">
            {{ auth()->user()->department->Department_name ?? 'Department' }}/ Employee / Details
        </div>
        <div class="user">
            {{ auth()->user()->Employee_Fname ?? '' }}
            {{ auth()->user()->Employee_Lname ?? '' }}
        </div>
    </div>
    <section class="md-employee-profile">
        <div class="md-employee-identity">
            <div class="md-employee-avatar">
                {{ strtoupper(substr($employee->Employee_Fname ?? '?', 0, 1)) }}
            </div>
            <div>
                <p class="md-employee-eyebrow">EMPLOYEE DETAILS</p>
                <h2>{{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}</h2>
                <span class="md-employee-id">{{ $employee->idEmployee }}</span>
            </div>
        </div>
        <div class="md-employee-contact">
            <div>
                <span>Email</span>
                <strong>{{ $employee->email ?? '-' }}</strong>
            </div>
            <div>
                <span>Phone</span>
                <strong>{{ $employee->phone ?? '-' }}</strong>
            </div>
        </div>
    </section>

    <section class="md-attendance-summary">
        <div class="md-section-heading">
            <div>
                <h3>Attendance Summary</h3>
                <p>Review attendance totals and choose a reporting period.</p>
            </div>
            <nav class="md-period-tabs" aria-label="Attendance period">
                <a href="{{ route('MDEmployeeDetail', ['id' => $employee->idEmployee, 'period' => 'week']) }}" class="{{ ($period ?? '') === 'week' ? 'active' : '' }}">Week</a>
                <a href="{{ route('MDEmployeeDetail', ['id' => $employee->idEmployee, 'period' => 'month']) }}" class="{{ ($period ?? 'month') === 'month' ? 'active' : '' }}">Month</a>
                <a href="{{ route('MDEmployeeDetail', ['id' => $employee->idEmployee, 'period' => '6months']) }}" class="{{ ($period ?? '') === '6months' ? 'active' : '' }}">6 Months</a>
            </nav>
        </div>
        <div class="cards md-employee-stats">
        <div class="card">
            <div class="label">PRESENT</div>
            <div class="value">{{ $totalPresent }}</div>
            <div class="small">Days attended</div>
        </div>
        <div class="card">
            <div class="label">LATE</div>
            <div class="value">{{ $totalLate }}</div>
            <div class="small">Late check-ins</div>
        </div>
        <div class="card">
            <div class="label">LEAVE</div>
            <div class="value">{{ $totalLeave }} </div>
            <div class="small">Leave days</div>
        </div>
        <div class="card">
            <div class="label">ABSENT</div>
            <div class="value">{{ $totalAbsent }}</div>
            <div class="small">Absent days</div>
        </div>
        </div>
    </section>

    <section class="md-attendance-history">
        <div class="md-section-heading">
            <div>
                <h3>Attendance History</h3>
                <p>Daily check-in and check-out records for the selected period.</p>
            </div>
        </div>
        <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>DATE</th>
                    <th>CHECK IN</th>
                    <th>CHECK OUT</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->date_display }}</td>
                        <td>{{ $attendance->check_in ?? '-' }}</td>
                        <td>{{ $attendance->check_out ?? '-' }}</td>
                        <td><x-attendance-status :status="$attendance->display_status" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4"><div class="empty">No attendance data for this period.</div></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </section>
    <div class="md-detail-actions">
        <a class="btn gray" href="{{ route('MDashboard') }}">Back to Employees</a>
    </div>
</main>
</body>
</html>
