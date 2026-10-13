<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>
<body>
    @include('MD.nav')
    <main class="main">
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
        <div class="page-title">
            <h2>Employees</h2>
            <p>View employees and their attendance Status.</p>
        </div>
        <form method="GET" action="{{ route('MDEmployee') }}">
            <div class="toolbar">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search Employee, Role or Email...">
                <button type="submit" class="btn">Search</button>
            </div>
        </form>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>EMPLOYEE</th>
                        <th>ROLE / POSITION</th>
                        <th>EMAIL</th>
                        <th>PHONE</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        @php($employeeStatus = $employee->employee_status)
                        <tr>
                            <td>{{ $employee->Employee_Fname ?? '' }}{{ $employee->Employee_Lname ?? '' }}</td>
                            <td>{{ $employee->role->idRole ?? '-' }}</td>
                            <td>{{ $employee->email ?? '-' }}</td>
                            <td>{{ $employee->phone ?? '-' }}</td>
                            <td>
                                @if ($employeeStatus == 'On Time')
                                    <span class="Status green">On Time</span>
                                @elseif ($employeeStatus == 'Late')
                                    <span class="Status yellow">Late</span>
                                @elseif ($employeeStatus == 'Leave')
                                    <span class="Status blue">Leave</span>
                                @else
                                    <span class="Status red">Absent</span>
                                @endif
                            </td>
                            <td>
                                <a class="link" href="{{ route('MDEmployeeInfo', $employee->idEmployee) }}">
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
        @if ($employees->hasPages())
            <div class="pagination">
                {{ $employees->withQueryString()->links() }}
            </div>
        @endif
    </main>
</body>
</html>
