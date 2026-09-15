<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HrDashboardController extends Controller
{
    // Adjust this to your org's official start time — used to flag "Late"
    private const LATE_CUTOFF = '09:00:00';

    // Adjust this to whatever string your LeaveRequest.Status column actually uses
    private const LEAVE_APPROVED_STATUS = 'Approved';

    public function index(Request $request)
    {
        $today = Carbon::today();

        $employees = Employee::with('department')->get();

        // idEmployee => Attendance row for today
        $todayAttendance = Attendance::whereDate('Date', $today)
            ->get()
            ->keyBy('idEmployee');

        // idEmployee => LeaveRequest approved and covering today
        $todayLeave = LeaveRequest::where('Status', self::LEAVE_APPROVED_STATUS)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->get()
            ->keyBy('idEmployee');

        // Build the table rows one employee at a time
        $attendances = [];

        foreach ($employees as $employee) {
            $attendance = $todayAttendance->get($employee->idEmployee);
            $onLeave = $todayLeave->has($employee->idEmployee);

            if ($onLeave) {
                $status = 'Leave';
                $statusClass = 'status-leave';
            } elseif ($attendance) {
                $isLate = $attendance->check_in && $attendance->check_in > self::LATE_CUTOFF;
                $status = $isLate ? 'Late' : 'On-time';
                $statusClass = $isLate ? 'status-late' : 'status-ontime';
            } else {
                $status = 'Absent';
                $statusClass = 'status-leave'; // reuse the muted badge style, or add a status-absent class in your CSS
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

            // Push this employee's finished row onto the list
            $attendances[] = [
                'avatar' => '', // No photo column on Employee yet, so the view falls back to initials.
                'initials' => $this->initials($fullName),
                'name' => $fullName,
                'emp_id' => $employee->idEmployee,
                'department' => $employee->department->DepartmentName ?? null,
                'date' => $today->format('M d, Y'),
                'clock_in' => $clockIn,
                'clock_out' => $clockOut,
                'status' => $status,
                'status_class' => $statusClass,
            ];
        }

        // Now count up the stats for the top cards by looping the finished rows
        $onTimeToday = 0;
        $totalLate = 0;
        $onLeaveOrAbsent = 0;

        foreach ($attendances as $row) {
            if ($row['status'] === 'On-time') {
                $onTimeToday++;
            } elseif ($row['status'] === 'Late') {
                $totalLate++;
            } elseif ($row['status'] === 'Leave' || $row['status'] === 'Absent') {
                $onLeaveOrAbsent++;
            }
        }

        return view('hrdashboard', [
            'attendances' => $attendances,
            'departments' => Department::orderBy('DepartmentName')->get(),
            'totalEmployee' => number_format($employees->count()),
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