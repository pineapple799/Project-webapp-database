<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesDepartment;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MDEmployeeController
{
    use ResolvesDepartment;

    public function MDEmployee(Request $request)
{
    $departmentId = $this->departmentId();
    $search = trim($request->search ?? '');
    $status = $request->status ?? 'all';
    $query = Employee::with(['role', 'attendances', 'leaveRequests'])->where('Primary_Department_id', $departmentId);

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where(
                'Employee_Fname',
                'like',
                "%{$search}%"
            )->orWhere(
                'Employee_Lname',
                'like',
                "%{$search}%"
            )->orWhere(
                'email',
                'like',
                "%{$search}%"
            )->orWhere(
                'idEmployee',
                'like',
                "%{$search}%"
            );
        });
    }

    if ($status == 'on_time') {

        $query->whereHas('attendances', function ($q) {
            $q->whereDate('Date', today())
              ->whereNotNull('check_in')
              ->whereTime(
                  'check_in',
                  '<=',
                  '09:00:00'
              );
        });

    }

    elseif ($status == 'late') {
        $query->whereHas('attendances', function ($q) {
            $q->whereDate('Date', today())
              ->whereNotNull('check_in')
              ->whereTime(
                  'check_in',
                  '>',
                  '09:00:00'
              );
        });
    }


    elseif ($status == 'leave') {

        $query->whereHas('leaveRequests', function ($q) {
            $q->whereDate(
                'start_date',
                '<=',
                today()
            )->whereDate(
                'end_date',
                '>=',
                today()
            );
        });
    }

    elseif ($status == 'absent') {

        $query->whereDoesntHave(
            'attendances',
            function ($q) {
                $q->whereDate('Date', today())
                  ->whereNotNull('check_in');
            }
        )

        ->whereDoesntHave(
            'leaveRequests',
            function ($q) {
                $q->whereDate(
                    'start_date',
                    '<=',
                    today()
                )->whereDate(
                    'end_date',
                    '>=',
                    today()
                );
            }
        );
    }
    $employees = $query->orderBy('Employee_Fname')->paginate(10)->withQueryString();
    $today = Carbon::today();
    $employees->getCollection()->transform(function (Employee $employee) use ($today) {
        $todayAttendance = $employee->attendances->first(function ($attendance) use ($today) {
            return Carbon::parse($attendance->Date)->isSameDay($today)&& $attendance->check_in !== null;
        });
        $todayLeave = $employee->leaveRequests->first(function ($leave) use ($today) {
            return Carbon::parse($leave->start_date)->startOfDay()->lte($today)&& Carbon::parse($leave->end_date)->startOfDay()->gte($today);
        });
        $employee->employee_status = $todayLeave
            ? 'Leave'
            : ($todayAttendance? ($todayAttendance->check_in <= '09:00:00' ? 'On Time' : 'Late'): 'Absent');
        return $employee;
    });

    $totalEmployee = Employee::where(
        'Primary_Department_id',
        $departmentId
    )->count();

    $presentToday = Attendance::whereDate(
        'Date',
        today()
    )->whereNotNull('check_in')
    ->whereTime(
            'check_in',
            '<=',
            '09:00:00'
        )->whereHas(
            'employee',
            fn ($q) =>
            $q->where(
                'Primary_Department_id',
                $departmentId
            )
        )->count();

    $lateToday = Attendance::whereDate(
        'Date',
        today()
    )->whereNotNull('check_in')
    ->whereTime(
            'check_in',
            '>',
            '09:00:00'
        )->whereHas(
            'employee',
            fn ($q) =>
            $q->where(
                'Primary_Department_id',
                $departmentId
            )
        )->count();

    $leaveToday = LeaveRequest::whereDate(
        'start_date',
        '<=',
        today()
    )->whereDate(
        'end_date',
        '>=',
        today()
        )->whereHas(
            'employee',
            fn ($q) =>
            $q->where(
                'Primary_Department_id',
                $departmentId
            )
        )->count();
    return view('MD.MDEmployee',compact('employees','totalEmployee','presentToday','lateToday','leaveToday','search','status'));
}
    public function MDEmployeeDetail(Request $request, $id)
    {
        $departmentId = $this->departmentId();
        $employee = Employee::where('idEmployee', $id)
            ->where(
                'Primary_Department_id',
                $departmentId
            )->firstOrFail();

        $period = in_array($request->period, ['week', 'month', '6months'], true)
            ? $request->period
            : 'month';
        $today = Carbon::today();
        $endDate = $today->copy()->endOfDay();

        if ($period === 'week') {
            $startDate = $today->copy()->startOfWeek();
        } elseif ($period === '6months') {
            $startDate = $today->copy()->subMonths(6)->startOfDay();
        } else {
            $startDate = $today->copy()->startOfMonth();
        }

        // Scope both attendance and leave data to the employee on this page.
        $attendances = Attendance::where('idEmployee', $employee->idEmployee)
            ->whereBetween('Date', [$startDate, $endDate])
            ->orderByDesc('Date')
            ->get();

        $leaveRequests = LeaveRequest::where('idEmployee', $employee->idEmployee)
            ->where('Status', 'Approved')
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->get();

        $leaveDates = collect();
        foreach ($leaveRequests as $leave) {
            $leaveStart = Carbon::parse($leave->start_date)->startOfDay()->max($startDate);
            $leaveEnd = Carbon::parse($leave->end_date)->startOfDay()->min($today);

            for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {
                $leaveDates->push($date->format('Y-m-d'));
            }
        }
        $leaveDates = $leaveDates->unique()->values();
        $leaveDateLookup = $leaveDates->flip();

        $attendances->each(function (Attendance $attendance) use ($leaveDateLookup): void {
            $attendance->date_display = $attendance->Date
                ? Carbon::parse($attendance->Date)->format('d/m/Y')
                : '-';

            $attendanceDate = Carbon::parse($attendance->Date)->format('Y-m-d');
            $attendance->display_status = isset($leaveDateLookup[$attendanceDate])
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

        $presentDates = $attendances->whereNotNull('check_in')
            ->map(fn ($attendance) => Carbon::parse($attendance->Date)->format('Y-m-d'))
            ->unique();
        $lateDates = $attendances->whereNotNull('check_in')
            ->filter(fn ($attendance) => $attendance->check_in > '09:00:00')
            ->map(fn ($attendance) => Carbon::parse($attendance->Date)->format('Y-m-d'))
            ->unique();

        $totalPresent = $presentDates->count();
        $totalLate = $lateDates->count();
        $totalLeave = $leaveDates->count();

        $workingDays = 0;
        for ($date = $startDate->copy()->startOfDay(); $date->lte($today); $date->addDay()) {
            if ($date->isWeekday()) {
                $workingDays++;
            }
        }

        $excusedOrAttendedDates = $presentDates->merge($leaveDates)->unique();
        $totalAbsent = max(0, $workingDays - $excusedOrAttendedDates->filter(
            fn ($date) => Carbon::parse($date)->isWeekday()
        )->count());
        return view('MD.MDEmployeeDetail',compact('employee','attendances','totalPresent','totalLate','totalLeave','totalAbsent','period'));
    }

public function MDEmployeeInfo($id)
{
    $departmentId = $this->departmentId();
    $employee = Employee::where('idEmployee', $id)->where('Primary_Department_id', $departmentId)->firstOrFail();
    return view('MD.MDEmployeeInfo',compact('employee'));
}
}
