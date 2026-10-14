<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My attendance</title>
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/attendance-status.css') }}">
</head>
<body>
    @include('MD.nav')
    <main class="main">
        <div class="topbar">
            <div class="crumb">{{ auth()->user()->department->DepartmentName ?? 'Department' }} / My attendance</div>
            <div class="user">{{ auth()->user()->Employee_Fname }} {{ auth()->user()->Employee_Lname }}</div>
        </div>
        <div class="page-title">
            <h2>Attendance</h2>
            <p>Record your attendance and view your attendance history.</p>
        </div>
        @if (session('success')) <div class="alert">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="alert leave-error">{{ session('error') }}</div> @endif
        <section class="cards attendance-cards">
            <div class="card">
                <div class="label">Today · {{ $todayDate }}</div>
                <div class="value attendance-value">
                    Clock in: {{ $clockInDisplay }}
                    <br>
                    Clock out: {{ $clockOutDisplay }}
                </div>
                <div class="form-actions attendance-actions">
                    <form method="POST" action="{{ route('MDAttendanceClockIn') }}">
                        @csrf
                        <button class="btn" type="submit" @disabled($todayAttendance?->check_in || now()->format('H:i:s') < '06:00:00' || now()->format('H:i:s') > '09:00:00')>Clock in</button>
                    </form>
                    <form method="POST" action="{{ route('MDAttendanceClockOut') }}">
                        @csrf
                        <button class="btn green" type="submit" @disabled(! $todayAttendance?->check_in || $todayAttendance?->check_out)>Clock out</button>
                    </form>
                </div>
                <div class="small">Clock-in available from 06:00 to 09:00.</div>
            </div>
            <div class="card">
                <div class="label">Today's status</div>
                <div class="value md-inline-2ace62c1">
                    @if ($todayAttendance?->check_out)
                        Clocked in and out
                    @elseif ($todayAttendance?->check_in)
                        Clocked in
                    @else
                        Not recorded
                    @endif
                </div>
                <div class="small">You can record attendance only for your own account.</div>
            </div>
        </section>
        <div class="page-title"><h2>Attendance history</h2></div>
        <section class="table-box">
            <table>
                <thead><tr><th>Date</th><th>Clock in</th><th>Clock out</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->date_display }}</td>
                            <td>{{ $attendance->check_in_display }}</td>
                            <td>{{ $attendance->check_out_display }}</td>
                            <td>
                                    @if(!$attendance->check_in)
                                        <x-attendance-status status="Absent" />
                                    @elseif(
                                        \Carbon\Carbon::parse($attendance->check_in)->format('H:i') > '09:00'
                                    )
                                        <x-attendance-status status="Late" />
                                    @else
                                        <x-attendance-status status="On Time" />
                                    @endif
                    @empty
                        <tr><td colspan="4" class="md-inline-2ace62c1">No attendance history yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
