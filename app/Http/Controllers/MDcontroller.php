<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MDcontroller
{
    private function departmentId()
    {
        return Auth::user()->Primary_Department_id;
    }
    public function dashboard(Request $request)
    {
        $departmentId = $this->departmentId();
        $currentEmployeeId = Auth::user()->idEmployee;
        $search = trim($request->input('search', ''));
        $Status = $request->input('Status', 'all');
        $totalEmployee = Employee::where(
            'Primary_Department_id',
            $departmentId
        )->where('idEmployee', '!=', $currentEmployeeId)->count();
        $approvedLeaveForAttendanceDate = function ($leave) {
            $leave->where('Status', 'Approved')
                ->whereColumn('LeaveRequest.start_date', '<=', 'Attendance.Date')
                ->whereColumn('LeaveRequest.end_date', '>=', 'Attendance.Date');
        };

        $query = Attendance::with(['employee.leaveRequests'])
            ->whereHas('employee', function ($q) use (
                $departmentId,
                $currentEmployeeId
            ) {
                $q->where('Primary_Department_id', $departmentId)
                    ->where('idEmployee', '!=', $currentEmployeeId);
            });

        if ($search !== '') {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where(function ($employee) use ($search) {
                    $employee->where(
                        'Employee_Fname',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'Employee_Lname',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'idEmployee',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'email',
                        'like',
                        "%{$search}%"
                    );
                });
            });
        }

        if ($Status === 'on_time') {
            $query->whereNotNull('check_in')
                ->whereTime('check_in', '<=', '09:00:00')
                ->whereDoesntHave('employee.leaveRequests', $approvedLeaveForAttendanceDate);
        } elseif ($Status === 'late') {
            $query->whereNotNull('check_in')
                ->whereTime('check_in', '>', '09:00:00')
                ->whereDoesntHave('employee.leaveRequests', $approvedLeaveForAttendanceDate);
        } elseif ($Status === 'leave') {
            $query->whereHas('employee.leaveRequests', $approvedLeaveForAttendanceDate);
        } elseif ($Status === 'absent') {
            $query->whereNull('check_in')
                ->whereDoesntHave('employee.leaveRequests', $approvedLeaveForAttendanceDate);
        }
        $attendances = $query
            ->orderByDesc('Date')
            ->orderByDesc('idAttendance')
            ->take(10)
            ->get();

        $attendances->each(function (Attendance $attendance) {
            $attendance->date_display = $attendance->Date
                ? Carbon::parse($attendance->Date)->format('d/m/Y')
                : '-';

            $onLeave = $attendance->employee?->leaveRequests->contains(
                function (LeaveRequest $leaveRequest) use ($attendance) {
                    return $leaveRequest->Status === 'Approved'
                        && Carbon::parse($leaveRequest->start_date)->startOfDay()->lte($attendance->Date)
                        && Carbon::parse($leaveRequest->end_date)->startOfDay()->gte($attendance->Date);
                }
            );

            $attendance->display_status = $onLeave
                ? 'Leave'
                : (!$attendance->check_in
                    ? 'Absent'
                    : ($attendance->check_in <= '09:00:00' ? 'On Time' : 'Late'));
            $attendance->display_status_class = match ($attendance->display_status) {
                'Leave' => 'blue',
                'Absent' => 'red',
                'On Time' => 'green',
                default => 'yellow',
            };
        });

        $onTimeToday = Attendance::whereDate('Date', today())
            ->whereHas('employee', function ($q) use (
                $departmentId,
                $currentEmployeeId
            ) {
                $q->where('Primary_Department_id', $departmentId)
                    ->where('idEmployee', '!=', $currentEmployeeId);
            })
            ->whereNotNull('check_in')
            ->whereTime('check_in', '<=', '09:00:00')
            ->count();

        $totalLate = Attendance::whereDate('Date', today())
            ->whereHas('employee', function ($q) use (
                $departmentId,
                $currentEmployeeId
            ) {
                $q->where('Primary_Department_id', $departmentId)
                    ->where('idEmployee', '!=', $currentEmployeeId);
            })
            ->whereNotNull('check_in')
            ->whereTime('check_in', '>', '09:00:00')
            ->count();

        $leave = LeaveRequest::whereHas(
            'employee',
            function ($q) use ($departmentId, $currentEmployeeId) {
                $q->where('Primary_Department_id', $departmentId)
                    ->where('idEmployee', '!=', $currentEmployeeId);
            }
        )->count();

        return view('MD.MdDashboard', compact('totalEmployee','onTimeToday','totalLate','leave','attendances','search','Status'));
    }
}
