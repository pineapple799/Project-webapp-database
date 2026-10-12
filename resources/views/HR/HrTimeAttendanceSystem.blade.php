<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Time Attendance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/EmployeeTimeAttendanceSystem.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>

<body>
@include('HR.nav')
    <!-- Main -->
    <main class="main">

        <h1>Time Attendance System</h1>
        <p class="subtitle">Daily Time Attendance</p>
        @php $user = Auth::user(); @endphp
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · {{ $user->role->Role_name }}</span>
            </div>
        </div>

        <div class="dashboard">

            <!-- LEFT -->
            <section>

                <div class="clock-card">

                    <p class="date">
                        {{ now()->format('l, d F Y') }}
                    </p>

                    <div id="clock">
                        {{ now()->format('H:i') }}
                    </div>

                    <p>📍 Headquarters, Bangkok</p>

                </div>


                <div class="buttons">

                    <form action="{{ route('HRattendance.clockIn') }}" method="POST">
                        @csrf

                        <button class="clock-in"
                            {{ $todayAttendance?->check_in ? 'disabled' : '' }}>

                            ⇥
                            <span>Clock in</span>

                        </button>
                    </form>


                    <form action="{{ route('HRattendance.clockOut') }}" method="POST">
                        @csrf

                        <button class="clock-out"
                            {{ !$todayAttendance?->check_in || $todayAttendance?->check_out ? 'disabled' : '' }}>

                            ⇥
                            <span>Clock out</span>

                        </button>
                    </form>

                </div>

            </section>


            <!-- RIGHT -->
            <section>

                <!-- Weekly -->
                <div class="week-card">

                    <h2>This Week's Timesheet</h2>

                    <div class="stats">

                        <div>
                            <small>Total Hours</small>
                            <strong>{{ $totalHours }}</strong>
                        </div>

                        <div>
                            <small>Overtime</small>
                            <strong>{{ $overtime }}</strong>
                        </div>

                        <div>
                            <small>Late</small>
                            <strong>{{ $lateCount }}</strong>
                            <small>times</small>
                        </div>

                    </div>

                </div>


                <!-- History -->
                <div class="history">

                    <h2>Recent Attendance History</h2>

                    <table>

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Clock in</th>
                                <th>Clock out</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        @foreach($recentAttendance as $attendance)

                            <tr>

                                <td>
                                    {{ \Carbon\Carbon::parse($attendance->Date)
                                        ->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $attendance->check_in ?? '-' }}
                                </td>

                                <td>
                                    {{ $attendance->check_out ?? '-' }}
                                </td>

                                <td>

                                    @if(!$attendance->check_in)
                                        <span class="status absent">
                                            Absent
                                        </span>

                                    @elseif(
                                        \Carbon\Carbon::parse($attendance->check_in)
                                        ->format('H:i') > '09:00'
                                    )

                                        <span class="status late">
                                            ● Late
                                        </span>

                                    @else

                                        <span class="status ontime">
                                            ● On Time
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

<<<<<<< HEAD
=======
                    <a class="history-link" href="{{ route("HrEmployeeLeaveHistory") }}">
                        View All History →
                    </a>

>>>>>>> 61c4b9d5c5aed513983a63e5df74cd190ae7bbd9
                </div>

            </section>

        </div>

    </main>

</div>


<script>

function updateClock() {

    const now = new Date();

    let hours = String(now.getHours()).padStart(2, '0');
    let minutes = String(now.getMinutes()).padStart(2, '0');
    let seconds = String(now.getSeconds()).padStart(2, '0');

    document.getElementById('clock').innerHTML =
        `${hours}:${minutes}<span>.${seconds}</span>`;
}

updateClock();
setInterval(updateClock, 1000);

</script>

</body>
</html>