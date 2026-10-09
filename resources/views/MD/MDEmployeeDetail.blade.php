<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>

<body>

@include('MD.nav')

<main class="main">

    <!-- =========================
         Topbar
    ========================== -->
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


    <!-- =========================
         Page Title
    ========================== -->
    <div class="page-title">

        <h2>
            Employee Details
        </h2>

        <p>
            Attendance information and work history of this employee.
        </p>

    </div>


    <!-- =========================
         Employee Information
    ========================== -->
    <div class="form-box">

        <p class="section-title">
            Employee Information
        </p>

        <div class="form-grid">

            <!-- Employee Name -->
            <div class="form-group">

                <label>
                    EMPLOYEE
                </label>

                <div class="info-value employee">

                    {{ $employee->Employee_Fname }}
                    {{ $employee->Employee_Lname }}

                </div>

            </div>


            <!-- Employee ID -->
            <div class="form-group">

                <label>
                    EMPLOYEE ID
                </label>

                <div class="info-value employee-id">

                    {{ $employee->idEmployee }}

                </div>

            </div>


            <!-- Email -->
            <div class="form-group">

                <label>
                    EMAIL
                </label>

                <div class="info-value">

                    {{ $employee->email }}

                </div>

            </div>


            <!-- Phone -->
            <div class="form-group">

                <label>
                    PHONE
                </label>

                <div class="info-value">

                    {{ $employee->phone ?? '-' }}

                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         Attendance Period
    ========================== -->
    <div class="table-box attendance-period">

        <div class="period-content">

            <div class="period-info">

                <strong class="period-title">
                    Attendance Summary
                </strong>

                <p class="period-description">
                    Select the period you want to view.
                </p>

            </div>


            <div class="period-buttons">

                <a
                    href="{{ route('MDEmployeeDetail', [
                        'id' => $employee->idEmployee,
                        'period' => 'week'
                    ]) }}"
                    class="btn"
                >
                    Week
                </a>

                <a
                    href="{{ route('MDEmployeeDetail', [
                        'id' => $employee->idEmployee,
                        'period' => 'month'
                    ]) }}"
                    class="btn"
                >
                    Month
                </a>

                <a
                    href="{{ route('MDEmployeeDetail', [
                        'id' => $employee->idEmployee,
                        'period' => '6months'
                    ]) }}"
                    class="btn"
                >
                    6 Months
                </a>

            </div>

        </div>

    </div>


    <!-- =========================
         Attendance Summary Cards
    ========================== -->
    <div class="cards">

        <!-- Present -->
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


        <!-- Late -->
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


        <!-- Leave -->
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


        <!-- Absent -->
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


    <!-- =========================
         Attendance Table
    ========================== -->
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

                            <span class="Status {{ $StatusClass }}">
                                {{ $Status }}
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


    <!-- =========================
         Back Button
    ========================== -->
    <div class="form-actions">

        <a
            class="btn gray"
            href="{{ route('MDashboard') }}"
        >
            Back to Employee
        </a>

    </div>

</main>

</body>
</html>