<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employees</title>

    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">

</head>


<body>

    @include('MD.nav')


    <main class="main">


        <!-- =========================
             TOP BAR
        ========================== -->

        <div class="topbar">

            <div class="crumb">
                {{ auth()->user()->department->Department_name ?? 'Department' }}
                / Employees
            </div>


            <div class="user">
                {{ auth()->user()->Employee_Fname ?? '' }}
                {{ auth()->user()->Employee_Lname ?? '' }}
            </div>

        </div>



        <!-- =========================
             PAGE TITLE
        ========================== -->

        <div class="page-title">

            <h2>
                Employees
            </h2>

            <p>
                View employees and their attendance status.
            </p>

        </div>



        <!-- =========================
             SEARCH + FILTER
        ========================== -->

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



        <!-- =========================
             EMPLOYEE TABLE
        ========================== -->

        <div class="table-box">

            <table>

                <thead>

                    <tr>

                        <th>
                            EMPLOYEE
                        </th>

                        <th>
                            ROLE / POSITION
                        </th>

                        <th>
                            EMAIL
                        </th>

                        <th>
                            PHONE
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            ACTION
                        </th>

                    </tr>

                </thead>


                <tbody>


                    @forelse ($employees as $employee)


                        @php

                            /*
                             * ============================
                             * Attendance วันนี้
                             * ============================
                             */

                            $todayAttendance = $employee->attendances
                                ->filter(function ($attendance) {

                                    return
                                        \Carbon\Carbon::parse($attendance->Date)
                                            ->isToday()
                                        &&
                                        $attendance->check_in !== null;

                                })
                                ->first();



                            /*
                             * ============================
                             * Leave วันนี้
                             * ============================
                             */

                            $todayLeave = $employee->leaveRequests
                                ->filter(function ($leave) {

                                    return
                                        \Carbon\Carbon::parse($leave->start_date)
                                            ->startOfDay()
                                            <= today()->startOfDay()

                                        &&

                                        \Carbon\Carbon::parse($leave->end_date)
                                            ->startOfDay()
                                            >= today()->startOfDay();

                                })
                                ->first();



                            /*
                             * ============================
                             * Employee Status
                             * ============================
                             */

                            if ($todayLeave) {

                                $employeeStatus = 'Leave';

                            } elseif ($todayAttendance) {

                                if ($todayAttendance->check_in <= '09:00:00') {

                                    $employeeStatus = 'On Time';

                                } else {

                                    $employeeStatus = 'Late';

                                }

                            } else {

                                $employeeStatus = 'Absent';

                            }

                        @endphp


                        <tr>


                            <!-- Employee -->

                            <td>

                                {{ $employee->Employee_Fname ?? '' }}

                                {{ $employee->Employee_Lname ?? '' }}

                            </td>



                            <!-- Role -->

                            <td>

                                {{ $employee->role->idRole ?? '-' }}

                            </td>



                            <!-- Email -->

                            <td>

                                {{ $employee->email ?? '-' }}

                            </td>



                            <!-- Phone -->

                            <td>

                                {{ $employee->phone ?? '-' }}

                            </td>



                            <!-- Status -->

                            <td>

                                @if ($employeeStatus == 'On Time')

                                    <span class="status green">
                                        On Time
                                    </span>


                                @elseif ($employeeStatus == 'Late')

                                    <span class="status yellow">
                                        Late
                                    </span>


                                @elseif ($employeeStatus == 'Leave')

                                    <span class="status blue">
                                        Leave
                                    </span>


                                @else

                                    <span class="status red">
                                        Absent
                                    </span>

                                @endif

                            </td>



                            <!-- Action -->

                            <td>

                                <a
                                    class="link"
                                    href="{{ route('MDEmployeeInfo', $employee->idEmployee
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
                                    No employees found.
                                </div>

                            </td>

                        </tr>

                    @endforelse


                </tbody>

            </table>

        </div>



        <!-- =========================
             PAGINATION
        ========================== -->

        @if ($employees->hasPages())

            <div class="pagination">

                {{ $employees->withQueryString()->links() }}

            </div>

        @endif


    </main>


</body>

</html>