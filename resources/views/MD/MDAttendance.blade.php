<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My attendance</title>
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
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
        @if (session('error')) <div class="alert" style="background:#ffeded;color:#c54a4a">{{ session('error') }}</div> @endif

        <section class="cards" style="grid-template-columns:repeat(2,minmax(0,1fr));">
            <div class="card">
                <div class="label">Today · {{ today()->format('d/m/Y') }}</div>
                <div class="value" style="font-size:18px">
                    Clock in: {{ $todayAttendance?->check_in ? \Illuminate\Support\Carbon::parse($todayAttendance->check_in)->format('H:i') : 'Not recorded' }}
                    <br>
                    Clock out: {{ $todayAttendance?->check_out ? \Illuminate\Support\Carbon::parse($todayAttendance->check_out)->format('H:i') : 'Not recorded' }}
                </div>
                <div class="form-actions" style="margin-top:16px">
                    <form method="POST" action="{{ route('MDAttendanceClockIn') }}">
                        @csrf
                        <button class="btn" type="submit" @disabled($todayAttendance?->check_in)>Clock in</button>
                    </form>
                    <form method="POST" action="{{ route('MDAttendanceClockOut') }}">
                        @csrf
                        <button class="btn green" type="submit" @disabled(! $todayAttendance?->check_in || $todayAttendance?->check_out)>Clock out</button>
                    </form>
                </div>
            </div>
            <div class="card">
                <div class="label">Today's status</div>
                <div class="value" style="font-size:18px">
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
                            <td>{{ $attendance->Date?->format('d/m/Y') }}</td>
                            <td>{{ $attendance->check_in ? \Illuminate\Support\Carbon::parse($attendance->check_in)->format('H:i') : '—' }}</td>
                            <td>{{ $attendance->check_out ? \Illuminate\Support\Carbon::parse($attendance->check_out)->format('H:i') : '—' }}</td>
                            <td>{{ $attendance->check_out ? 'Complete' : ($attendance->check_in ? 'Clocked in' : 'No clock-in recorded') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center">No attendance history yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
        <div class="pagination">{{ $attendances->links() }}</div>
    </main>
</body>
</html>
