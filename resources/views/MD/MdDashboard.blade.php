<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Department Head Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    @include('MD.nav')

    <main class="main-content">

        <!-- =========================
             HEADER
        ========================== -->

        <header class="header-section">

            <h1>
                Department Head Dashboard
            </h1>

            <p>
                Overview of your department's employees, attendance and work.
            </p>

        </header>


        <!-- =========================
             EMPLOYEE / ATTENDANCE OVERVIEW
        ========================== -->

        <section class="stats-container">

            <!-- Total Employees -->

            <div class="stat-card">

                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Total Employees
                    </span>

                    <h2 class="stat-value">
                        {{ $totalEmployee ?? 0 }}
                    </h2>

                </div>

            </div>


            <!-- On Time -->

            <div class="stat-card">

                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        On Time Today
                    </span>

                    <h2 class="stat-value">
                        {{ $onTimeToday ?? 0 }}
                    </h2>

                </div>

            </div>


            <!-- Late -->

            <div class="stat-card">

                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Total Late
                    </span>

                    <h2 class="stat-value">
                        {{ $totalLate ?? 0 }}
                    </h2>

                </div>

            </div>


            <!-- Leave -->

            <div class="stat-card">

                <div class="icon-bg bg-purple">
                    <i class="fa-regular fa-calendar-xmark"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Leave
                    </span>

                    <h2 class="stat-value">
                        {{ $leave ?? 0 }}
                    </h2>

                </div>

            </div>

        </section>


        <!-- =========================
             DEPARTMENT OVERVIEW
        ========================== -->

        <section class="stats-container">

            <!-- Teams -->

            <div class="stat-card">

                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-people-group"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Teams
                    </span>

                    <h2 class="stat-value">
                        {{ $totalTeam ?? 0 }}
                    </h2>

                </div>

            </div>


            <!-- Projects -->

            <div class="stat-card">

                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Projects
                    </span>

                    <h2 class="stat-value">
                        {{ $totalProject ?? 0 }}
                    </h2>

                </div>

            </div>

        </section>


        <!-- =========================
             ATTENDANCE FILTER
        ========================== -->

        <div class="filter-card">

            <!-- Search -->

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    placeholder="Search Employee ID or Name"
                >

            </div>


            <!-- Date Filter -->

            <select class="filter-select">

                <option value="today">
                    Today
                </option>

                <option value="week">
                    This Week
                </option>

                <option value="month">
                    This Month
                </option>

            </select>


            <!-- Status Filter -->

            <select class="filter-select">

                <option value="">
                    All Statuses
                </option>

                <option value="on-time">
                    On Time
                </option>

                <option value="late">
                    Late
                </option>

                <option value="leave">
                    Leave
                </option>

                <option value="absent">
                    Absent
                </option>

            </select>

        </div>


        <!-- =========================
             ATTENDANCE TABLE
        ========================== -->

        <div class="table-card">

            <table class="attendance-table">

                <thead>

                    <tr>

                        <th>
                            Employee
                        </th>

                        <th>
                            ID
                        </th>

                        <th>
                            Date
                        </th>

                        <th>
                            Clock In
                        </th>

                        <th>
                            Clock Out
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($attendances ?? [] as $row)

                        @php
                            $employee = $row->employee;
                        @endphp

                        <tr>

                            <!-- Employee -->

                            <td class="emp-profile">

                                <div class="avatar-initials">

                                    {{ strtoupper(
                                        substr(
                                            $employee->Employee_Fname ?? 'E',
                                            0,
                                            1
                                        )
                                    ) }}

                                </div>

                                <span class="emp-name">

                                    {{ $employee->Employee_Fname ?? '-' }}
                                    {{ $employee->Employee_Lname ?? '' }}

                                </span>

                            </td>


                            <!-- Employee ID -->

                            <td class="text-muted">

                                {{ $employee->idEmployee ?? '-' }}

                            </td>


                            <!-- Date -->

                            <td class="text-muted">

                                {{ $row->Date
                                    ? $row->Date->format('d/m/Y')
                                    : '-' }}

                            </td>


                            <!-- Clock In -->

                            <td>

                                @if ($row->check_in)

                                    <strong class="time-text">

                                        {{ \Carbon\Carbon::parse($row->check_in)->format('H:i') }}

                                    </strong>

                                @else

                                    -

                                @endif

                            </td>


                            <!-- Clock Out -->

                            <td class="text-muted">

                                @if ($row->check_out)

                                    {{ \Carbon\Carbon::parse($row->check_out)->format('H:i') }}

                                @else

                                    -

                                @endif

                            </td>


                            <!-- Status -->

                            <td>

                                @if (!$row->check_in)

                                    <span class="status-badge status-leave">
                                        Absent
                                    </span>

                                @elseif (
                                    \Carbon\Carbon::parse($row->check_in)->format('H:i') > '09:00'
                                )

                                    <span class="status-badge status-late">
                                        Late
                                    </span>

                                @else

                                    <span class="status-badge status-ontime">
                                        On Time
                                    </span>

                                @endif

                            </td>


                            <!-- Action -->

                            <td>

                                <a
                                    href="#"
                                    class="action-link"
                                >
                                    View profile
                                </a>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="7"
                                style="text-align:center;"
                            >

                                No attendance data found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


       
    </main>

</body>

</html>