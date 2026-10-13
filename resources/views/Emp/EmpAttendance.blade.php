<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"rel="stylesheet">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/emp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/taskemp.css') }}">
    <title>Employee Attendance</title>
</head>
<body>
    @include('Emp.nav')
    <main class="emp-main">

    <div class="dashboard-header">
        <div>
            <h1 class="">Dashboard</h1>
            <p>Attendance Overview, Assigned Tasks, And Leave History</p>
        </div>

    @php $user = Auth::user(); @endphp
    <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }}  {{ $user->role->Role_name }}</span>
            </div>
        </div>

    <div class="dashboard-grid">

        <section class="dashboard-card attendance-card">

            <div class="card-header">
                <div class="card-title">
                    <div class="card-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>

                    <h2>Attendance History</h2>
                </div>
            </div>

            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($Attendance as $atten)
                        <tr>
                            <td>{{ $atten->Date }}</td>
                            <td>{{ $atten->check_in ?? '-' }}</td>
                            <td>{{ $atten->check_out ?? '-' }}</td>
                            <td>
                                <span class="attendance-status normal">
                                    Normal
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </section>


        <section class="dashboard-card task-card">

            <div class="card-header">
                <div class="card-title">
                    <div class="card-icon">
                        <i class="fa-regular fa-clipboard"></i>
                    </div>

                    <h2>Assigned Tasks</h2>
                </div>
            </div>

            <div class="task-list">

                @foreach ($TaskAssigned as $TaskAssigns)

                    @if ($TaskAssigns->task)
                        <a href="{{ route('EmpTaskShow', $TaskAssigns->task->idTask) }}" class="task-item task-item-link">

                            <div class="task-top">
                                <h3>
                                    {{ $TaskAssigns->task->NameTask ?? 'No task' }}
                                </h3>
                            </div>

                            <div class="task-bottom">

                                @php
                                    $endDate = \Carbon\Carbon::parse(
                                        $TaskAssigns->task->EndDate
                                    );

                                    $daysLeft = $endDate->diffInDays(now(), false);

                                    if ($daysLeft >= 0) {
                                        $dueClass = 'due-urgent';
                                    } elseif ($daysLeft >= -2) {
                                        $dueClass = 'due-warning';
                                    } else {
                                        $dueClass = 'due-normal';
                                    }
                                @endphp

                                <span class="task-due {{ $dueClass }}">
                                    <i class="fa-regular fa-clock"></i>
                                    {{ $endDate->format('d M') }}
                                </span>

                                <span class="task-status in-progress">
                                    {{ $TaskAssigns->task->Status ?? 'No status' }}
                                </span>

                            </div>

                        </a>
                    @endif

                @endforeach

            </div>



        </section>

    </div>


    <section class="dashboard-card leave-card-dashboard">

        <div class="card-header">

            <div class="card-title">

                <div class="card-icon">
                    <i class="fa-regular fa-calendar-days"></i>
                </div>

                <h2>Leave History</h2>

            </div>

            <a href="{{ route('LeaveSystem') }}" class="see-all">
                See All <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <div class="leave-content">

            <div class="leave-list">

                @foreach ($LeaveRequests as $Leave)

                    <div class="leave-item">

                        <div class="leave-item-header">

                            <strong>
                                {{ $Leave->reason }}
                            </strong>

                            <span class="leave-status leave-status-pending">
                                {{ $Leave->Status }}
                            </span>

                        </div>

                        <div class="leave-date">
                            {{ $Leave->start_date }} - {{ $Leave->end_date }}
                        </div>

                        <div class="leave-reason">
                            {{ $Leave->reason }}
                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

</main>

</body>

</html>