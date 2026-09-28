<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Department Head Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>

<body>

    @include('MD.nav')

    <main class="main">

        <!-- Top Bar -->
        <div class="topbar">

            <div class="crumb">
                {{ auth()->user()->department->Department_name ?? 'Department' }}
                / Dashboard
            </div>

            <div class="user">
                {{ auth()->user()->Employee_Fname ?? '' }}
                {{ auth()->user()->Employee_Lname ?? '' }}
            </div>

        </div>


        <!-- Page Title -->
        <div class="page-title">

            <h2>Department Head Dashboard</h2>

            <p>
                Overview of your department's employees,
                attendance, teams, and work.
            </p>

        </div>


        <!-- Dashboard Cards -->
        <div class="cards">

            <!-- Total Employees -->
            <div class="card">

                <div class="label">
                    Total Employees
                </div>

                <div class="value">
                    {{ $totalEmployee }}
                </div>

                <div class="small">
                    Employees in your department
                </div>

            </div>


            <!-- On Time Today -->
            <div class="card">

                <div class="label">
                    On Time Today
                </div>

                <div class="value">
                    {{ $onTimeToday }}
                </div>

                <div class="small">
                    Checked in before 09:00
                </div>

            </div>


            <!-- Late Today -->
            <div class="card">

                <div class="label">
                    Late Today
                </div>

                <div class="value">
                    {{ $totalLate }}
                </div>

                <div class="small">
                    Checked in after 09:00
                </div>

            </div>


            <!-- Leave Requests -->
            <div class="card">

                <div class="label">
                    Leave Requests
                </div>

                <div class="value">
                    {{ $leave }}
                </div>

                <div class="small">
                    Requests in department
                </div>

            </div>

        </div>
 <form
            method="GET"
            action="{{ route('MDEmployee') }}"
        >

            <div class="toolbar">


                <!-- Search -->

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search Employee, Role or Email..."
                >


                <!-- Status -->

                <select name="status">

                    <option
                        value="all"
                        {{ ($status ?? 'all') == 'all' ? 'selected' : '' }}
                    >
                        All
                    </option>


                    <option
                        value="on_time"
                        {{ ($status ?? '') == 'on_time' ? 'selected' : '' }}
                    >
                        On Time
                    </option>


                    <option
                        value="late"
                        {{ ($status ?? '') == 'late' ? 'selected' : '' }}
                    >
                        Late
                    </option>


                    <option
                        value="leave"
                        {{ ($status ?? '') == 'leave' ? 'selected' : '' }}
                    >
                        Leave
                    </option>


                    <option
                        value="absent"
                        {{ ($status ?? '') == 'absent' ? 'selected' : '' }}
                    >
                        Absent
                    </option>

                </select>


                <!-- Search Button -->

                <button
                    type="submit"
                    class="btn"
                >
                    Search
                </button>

            </div>

        </form>

        <!-- Attendance Table -->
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

                            $status = !$attendance->check_in
                                ? 'Absent'
                                : (
                                    $attendance->check_in <= '09:00:00'
                                    ? 'On Time'
                                    : 'Late'
                                );

                        @endphp


                        <tr>

                            <!-- Employee -->
                            <td>
                                {{ $attendance->employee->Employee_Fname ?? '-' }}
                                {{ $attendance->employee->Employee_Lname ?? '' }}
                            </td>


                            <!-- Date -->
                            <td>
                                {{ optional($attendance->Date)->format('d/m/Y') }}
                            </td>


                            <!-- Check In -->
                            <td>
                                {{ $attendance->check_in ?? '-' }}
                            </td>


                            <!-- Check Out -->
                            <td>
                                {{ $attendance->check_out ?? '-' }}
                            </td>


                            <!-- Status -->
                            <td>

                                <span class="status
                                    {{
                                        $status == 'On Time'
                                            ? 'green'
                                            : (
                                                $status == 'Late'
                                                ? 'yellow'
                                                : 'red'
                                            )
                                    }}"
                                >
                                    {{ $status }}
                                </span>

                            </td>


                            <!-- Action -->
                            <td>

                                <a
                                    class="link"
                                    href="{{ route(
                                        'MDEmployeeDetail',
                                        $attendance->employee->idEmployee
                                    ) }}"
                                >
                                    View Details
                                </a>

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