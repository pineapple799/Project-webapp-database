<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class HrDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Work out which single date to check attendance/leave status for,
        // based on the dropdown selection (defaults to today).
        $dateFilter = $request->query('date_filter', 'today');

        if ($dateFilter === 'yesterday') {
            $today = Carbon::yesterday();
        } elseif ($dateFilter === 'this_week') {
            $today = Carbon::now()->startOfWeek(); // Monday of this week
        } elseif ($dateFilter === 'this_month') {
            $today = Carbon::now()->startOfMonth(); // 1st of this month
        } elseif ($dateFilter === 'this_year') {
            $today = Carbon::now()->startOfYear(); // Jan 1st of this year
        } else {
            $today = Carbon::today();
        }

        $lateCutoff = '09:00:00'; // after this time = "Late"
        $leaveApprovedStatus = 'Approved'; // must match your LeaveRequest.Status value

        // Get today's attendance and leave records, keyed by employee ID
        $todayAttendance = Attendance::whereDate('Date', $today)->get()->keyBy('idEmployee');
        $todayLeave = LeaveRequest::where('Status', $leaveApprovedStatus)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->get()
            ->keyBy('idEmployee');

        // --------------------------------------------------
        // STEP 1: Work out EVERY employee's status today (needed for both
        // the stat cards AND the status filter dropdown)
        // --------------------------------------------------
        $allEmployees = Employee::with('department')->get();

        $onTimeToday = 0;
        $totalLate = 0;
        $onLeaveOrAbsent = 0;

        $allRows = []; // every employee, turned into a display-ready row

        foreach ($allEmployees as $employee) {
            $attendance = $todayAttendance->get($employee->idEmployee);
            $onLeave = $todayLeave->has($employee->idEmployee);

            if ($onLeave) {
                $status = 'Leave';
                $statusClass = 'status-leave';
                $onLeaveOrAbsent++;
            } elseif ($attendance && $attendance->check_in > $lateCutoff) {
                $status = 'Late';
                $statusClass = 'status-late';
                $totalLate++;
            } elseif ($attendance) {
                $status = 'On-time';
                $statusClass = 'status-ontime';
                $onTimeToday++;
            } else {
                $status = 'Absent';
                $statusClass = 'status-leave';
                $onLeaveOrAbsent++;
            }

            $fullName = trim($employee->Employee_Fname.' '.$employee->Employee_Lname);

            $clockIn = '-';
            if ($attendance && $attendance->check_in) {
                $clockIn = Carbon::parse($attendance->check_in)->format('h:i A');
            }

            $clockOut = '-';
            if ($attendance && $attendance->check_out) {
                $clockOut = Carbon::parse($attendance->check_out)->format('h:i A');
            }

            $allRows[] = [
                'avatar' => '',
                'initials' => $this->initials($fullName),
                'name' => $fullName,
                'emp_id' => $employee->idEmployee,
                'department_id' => $employee->Primary_Department_id,
                'department' => $employee->department->DepartmentName ?? null,
                'date' => $today->format('M d, Y'),
                'clock_in' => $clockIn,
                'clock_out' => $clockOut,
                'status' => $status,
                'status_class' => $statusClass,
            ];
        }

        // --------------------------------------------------
        // STEP 2: Apply filters from the request (search box, department, status)
        // --------------------------------------------------
        $search = $request->query('search');
        $departmentFilter = $request->query('department');
        $statusFilter = $request->query('status');

        $filteredRows = [];

        foreach ($allRows as $row) {
            if ($search && ! str_contains(strtolower($row['name']), strtolower($search))
                && ! str_contains(strtolower($row['emp_id']), strtolower($search))) {
                continue; // skip this row, doesn't match the search text
            }

            if ($departmentFilter && $row['department_id'] !== $departmentFilter) {
                continue;
            }

            if ($statusFilter && $row['status'] !== $statusFilter) {
                continue;
            }

            $filteredRows[] = $row;
        }

        // --------------------------------------------------
        // STEP 3: Paginate the FILTERED results manually (10 per page)
        // --------------------------------------------------
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pageItems = array_slice($filteredRows, ($currentPage - 1) * $perPage, $perPage);

        $employeesPage = new LengthAwarePaginator(
            $pageItems,
            count($filteredRows),
            $perPage,
            $currentPage,
            ['path' => $request->url()]
        );

        // Keep the filters in the pagination links (?page=2&search=...) when you click Next/2/3 etc.
        $employeesPage->appends($request->query());

        return view('HR.HrDashboard', [
            'attendances' => $pageItems, // just this page's rows for the table
            'employeesPage' => $employeesPage, // paginator object, for the buttons
            'departments' => Department::orderBy('DepartmentName')->get(),
            'totalEmployee' => number_format($allEmployees->count()),
            'onTimeToday' => number_format($onTimeToday),
            'totalLate' => number_format($totalLate),
            'leave' => number_format($onLeaveOrAbsent),
        ]);
    }

    private function initials(?string $name): string
    {
        if (! $name) {
            return '?';
        }

        $parts = explode(' ', trim($name));

        return strtoupper(substr($parts[0], 0, 1).substr($parts[1] ?? '', 0, 1));
    }
}
