<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/Hrdashboard.css') }}">


    <title>Document</title>
</head>

<body>
    @include('TeamLeader.nav')
    <main class="main-content">

        <header class="header-section">
            <h1>Team Leader Dashboard</h1>
            <br>
            <h2>Attendance Overview</h2>
            <br>
        </header>

        {{-- Statistics --}}
        <section class="stats-container">
            

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">All Member</span>
                    <h2 class="stat-value">{{ $member_all_count }} lists</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">On-Time Day</span>
                    <h2 class="stat-value">{{ $member_today_count }} lists</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total Late</span>
                    <h2 class="stat-value">{{ $member_late_count }} lists</h2>
                </div>
            </div>

        </section>
        <br>
        <h2>Current Team Status View All</h2>
        <div class="table-card">
            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($members_today as $member)
                        <tr>
                            <td class="emp-profile">
                                {{ $member->employee->Employee_Fname }}
                                {{ $member->employee->Employee_Lname }}
                            </td>

                            <td>{{\Carbon\Carbon::parse($member->employee->attendances->first()?->Date ?? '-')->format('d M Y') }}</td>
                            
                            <td>{{ $member->employee->attendances->first()?->check_in ?? '-' }}</td>
                            <td>{{ $member->employee->attendances->first()?->check_out ?? '-' }}</td>
                            
                            
                            @if ($member->employee->attendances->first()?->check_in >= '09:00:00')
                                <td>Late</td>
                            @else
                                <td>On-Time</td>
                            @endif

                            


                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">ไม่มีข้อมูล</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
        </div>
    </main>

</body>

</html>