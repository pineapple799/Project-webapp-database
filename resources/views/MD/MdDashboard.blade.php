<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Head Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>
<body>
    @include('MD.nav')
    <main class="main">
        <div class="topbar">
            <div class="crumb">
                {{ auth()->user()->department->Department_name ?? 'Department' }}
            </div>
            <div class="user">
                {{ auth()->user()->Employee_Fname ?? '' }}
                {{ auth()->user()->Employee_Lname ?? '' }}
            </div>
        </div>
        <div class="page-title">
            <h2>Department Head Dashboard</h2>
            <p>Overview of your department's employees,attendance, teams, and work.</p>
        </div>
        <div class="cards">
            <div class="card">
                <div class="label">Total Employees</div>
                <div class="value">{{ $totalEmployee }}</div>
                <div class="small">Employees in your department</div>
            </div>
            <div class="card">
                <div class="label">On Time Today</div>
                <div class="value">{{ $onTimeToday }}</div>
                <div class="small">Checked in before 09:00</div>
            </div>
            <div class="card">
                <div class="label">Late Today</div>
                <div class="value">{{ $totalLate }}</div>
                <div class="small">Checked in after 09:00</div>
            </div>
            <div class="card">
                <div class="label">Leave Requests</div>
                <div class="value">{{ $leave }}</div>
                <div class="small">Requests in department</div>
            </div>
        </div>
        <form method="GET" action="{{ route('MDashboard') }}">
            <div class="toolbar">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, employee ID or email..." autocomplete="off">
                <select name="Status">
                    <option value="all" {{ ($Status ?? 'all') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="on_time" {{ ($Status ?? '') == 'on_time' ? 'selected' : '' }}>On Time</option>
                    <option value="late" {{ ($Status ?? '') == 'late' ? 'selected' : '' }}>Late</option>
                    <option value="leave" {{ ($Status ?? '') == 'leave' ? 'selected' : '' }}>Leave</option>
                    <option value="absent" {{ ($Status ?? '') == 'absent' ? 'selected' : '' }}>Absent</option>
                </select>
                <button type="submit" class="btn">Search</button>
                @if(
                    !empty($search)||($Status ?? 'all') !== 'all'
                )
                    <a href="{{ route('MDashboard') }}" class="btn gray">Clear</a>
                @endif
            </div>
        </form>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>EMPLOYEE</th>
                        <th>DATE</th>
                        <th>CHECK IN</th>
                        <th>CHECK OUT</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                        @php
                            if (!$attendance->check_in) {
                                $Status = 'Absent';
                                $StatusClass = 'red';

                            } elseif ($attendance->check_in <= '09:00:00') {
                                $Status = 'On Time';
                                $StatusClass = 'green';
                            } else {
                                $Status = 'Late';
                                $StatusClass = 'yellow';
                            }
                        @endphp
                        <tr>
                            <td>
                                {{ $attendance->employee->Employee_Fname ?? '-' }}
                                {{ $attendance->employee->Employee_Lname ?? '' }}
                            </td>
                            <td>
                                {{ $attendance->date_display }}
                            </td>
                            <td>
                                {{ $attendance->check_in ?? '-' }}
                            </td>
                            <td>
                                {{ $attendance->check_out ?? '-' }}
                            </td>
                            <td>
                                <span class="Status {{ $StatusClass }}">{{ $Status }}</span>
                            </td>
                            <td>
                                @if($attendance->employee)
                                    <a class="link" href="{{ route('MDEmployeeDetail',['id' => $attendance->employee->idEmployee])}}">
                                        View Details
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    No attendance data
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
