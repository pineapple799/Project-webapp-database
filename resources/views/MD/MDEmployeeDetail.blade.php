<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Details</title>

    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>

<body>

@include('MD.nav')

<main class="main">

    <!-- Topbar -->
    <div class="topbar">

        <div class="crumb">
            {{ auth()->user()->department->Department_name ?? 'Department' }}
            / Employee / Details
        </div>

        <div class="user">
            {{ auth()->user()->Employee_Fname ?? '' }}
            {{ auth()->user()->Employee_Lname ?? '' }}
        </div>

    </div>


    <!-- Page Title -->
    <div class="page-title">

        <h2>
            Employee Details
        </h2>

        <p>
            Attendance information and work history of this employee.
        </p>

    </div>


    <!-- Employee Information -->
    <div class="form-box">

        <p class="section-title">
            Employee Information
        </p>

        <div class="form-grid">

            <div class="form-group">

                <label>
                    EMPLOYEE
                </label>

                <input
                    type="text"
                    value="{{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}"
                    disabled
                >

            </div>


            <div class="form-group">

                <label>
                    EMPLOYEE ID
                </label>

                <input
                    type="text"
                    value="{{ $employee->idEmployee }}"
                    disabled
                >

            </div>


            <div class="form-group">

                <label>
                    EMAIL
                </label>

                <input
                    type="text"
                    value="{{ $employee->email }}"
                    disabled
                >

            </div>


            <div class="form-group">

                <label>
                    PHONE
                </label>

                <input
                    type="text"
                    value="{{ $employee->phone ?? '-' }}"
                    disabled
                >

            </div>

        </div>

    </div>


    <!-- Period -->
    <div class="table-box" style="margin-top:20px; padding:20px;">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
        ">

            <div>

                <strong style="font-size:18px;">
                    Attendance Summary
                </strong>

                <p style="margin:5px 0 0 0; color:#789;">
                    Select the period you want to view.
                </p>

            </div>


            <div style="display:flex; gap:10px;">

                <a
                    href="{{ route('MDEmployeeDetail', ['id' => $employee->idEmployee, 'period' => 'week']) }}"
                    class="btn"
                >
                    Week
                </a>

                <a
                    href="{{ route('MDEmployeeDetail', ['id' => $employee->idEmployee, 'period' => 'month']) }}"
                    class="btn"
                >
                    Month
                </a>

                <a
                    href="{{ route('MDEmployeeDetail', ['id' => $employee->idEmployee, 'period' => '6months']) }}"
                    class="btn"
                >
                    6 Months
                </a>

            </div>

        </div>

    </div>


    <!-- Attendance Cards -->
    <div class="cards">

        <div class="card">

            <div class="label">
                PRESENT
            </div>

            <div class="value">
                {{ $totalPresent }}
            </div>

            <div class="small">
                Days attended
            </div>

        </div>


        <div class="card">

            <div class="label">
                LATE
            </div>

            <div class="value">
                {{ $totalLate }}
            </div>

            <div class="small">
                Late check-ins
            </div>

        </div>


        <div class="card">

            <div class="label">
                LEAVE
            </div>

            <div class="value">
                {{ $totalLeave }}
            </div>

            <div class="small">
                Leave days
            </div>

        </div>


        <div class="card">

            <div class="label">
                ABSENT
            </div>

            <div class="value">
                {{ $totalAbsent }}
            </div>

            <div class="small">
                Absent days
            </div>

        </div>

    </div>


    <!-- Attendance Table -->
    <div class="table-box">

        <table>

            <thead>

                <tr>

                    <th>
                        DATE
                    </th>

                    <th>
                        CHECK IN
                    </th>

                    <th>
                        CHECK OUT
                    </th>

                    <th>
                        STATUS
                    </th>

                </tr>

            </thead>


            <tbody>

            @forelse($attendances as $attendance)

                @php

                    if (!$attendance->check_in) {

                        $status = 'Absent';
                        $statusClass = 'red';

                    } elseif ($attendance->check_in <= '09:00:00') {

                        $status = 'On Time';
                        $statusClass = 'green';

                    } else {

                        $status = 'Late';
                        $statusClass = 'yellow';

                    }

                @endphp


                <tr>

                    <td>
                        {{ optional($attendance->Date)->format('d/m/Y') }}
                    </td>


                    <td>
                        {{ $attendance->check_in ?? '-' }}
                    </td>


                    <td>
                        {{ $attendance->check_out ?? '-' }}
                    </td>


                    <td>

                        <span class="status {{ $statusClass }}">
                            {{ $status }}
                        </span>

                    </td>

                </tr>


            @empty

                <tr>

                    <td colspan="4">

                        <div class="empty">
                            No attendance data for this period.
                        </div>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>
    <div class="form-actions">
        <a class="btn gray" href="{{ route('MDEmployee') }}">Back to Employee</a>
    </div>
</main>
</body>
</html>