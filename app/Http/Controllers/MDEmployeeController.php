<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesDepartment;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MDEmployeeController extends Controller
{
    use ResolvesDepartment;

    public function MDEmployee(Request $request)
{
    $departmentId = $this->departmentId();

    $search = trim($request->search ?? '');
    $status = $request->status ?? 'all';
    $roleId = trim((string) $request->input('role', ''));
    $roles = Role::orderBy('Role_name')->get(['idRole', 'Role_name']);

    $query = Employee::with(['role', 'attendances', 'leaveRequests'])
        ->where('Primary_Department_id', $departmentId)
        ->where('idEmployee', '!=', Auth::user()->idEmployee);


    // =========================
    // Search Employee
    // =========================

    if ($search !== '') {

        $query->where(function ($q) use ($search) {

            $q->where(
                'Employee_Fname',
                'like',
                "%{$search}%"
            )
            ->orWhere(
                'Employee_Lname',
                'like',
                "%{$search}%"
            )
            ->orWhere(
                'email',
                'like',
                "%{$search}%"
            )
            ->orWhere(
                'idEmployee',
                'like',
                "%{$search}%"
            );

        });
    }

    if ($roleId !== '') {
        $query->where('idRole', $roleId);
    }


    // =========================
    // Filter Status
    // =========================

    // On Time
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


    // Late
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


    // Leave
    elseif ($status == 'leave') {

        $query->whereHas('leaveRequests', function ($q) {

            $q->whereDate(
                'start_date',
                '<=',
                today()
            )
            ->whereDate(
                'end_date',
                '>=',
                today()
            );

        });

    }


    // Absent
    elseif ($status == 'absent') {

        // ไม่มีการ Check In วันนี้
        $query->whereDoesntHave(
            'attendances',
            function ($q) {

                $q->whereDate('Date', today())
                  ->whereNotNull('check_in');

            }
        )

        // และไม่ได้ลาในวันนี้
        ->whereDoesntHave(
            'leaveRequests',
            function ($q) {

                $q->whereDate(
                    'start_date',
                    '<=',
                    today()
                )
                ->whereDate(
                    'end_date',
                    '>=',
                    today()
                );

            }
        );

    }


    // =========================
    // Get Employees
    // =========================

    $employees = $query
        ->orderBy('Employee_Fname')
        ->paginate(10)
        ->withQueryString();

    $today = Carbon::today();
    $employees->getCollection()->transform(function (Employee $employee) use ($today) {
        $todayAttendance = $employee->attendances->first(function ($attendance) use ($today) {
            return Carbon::parse($attendance->Date)->isSameDay($today)
                && $attendance->check_in !== null;
        });

        $todayLeave = $employee->leaveRequests->first(function ($leave) use ($today) {
            return Carbon::parse($leave->start_date)->startOfDay()->lte($today)
                && Carbon::parse($leave->end_date)->startOfDay()->gte($today);
        });

        $employee->employee_status = $todayLeave
            ? 'Leave'
            : ($todayAttendance
                ? ($todayAttendance->check_in <= '09:00:00' ? 'On Time' : 'Late')
                : 'Absent');

        return $employee;
    });


    // =========================
    // Statistics
    // =========================

    $totalEmployee = Employee::where(
        'Primary_Department_id',
        $departmentId
    )->count();


    // On Time Today
    $presentToday = Attendance::whereDate(
        'Date',
        today()
    )
        ->whereNotNull('check_in')
        ->whereTime(
            'check_in',
            '<=',
            '09:00:00'
        )
        ->whereHas(
            'employee',
            fn ($q) =>
            $q->where(
                'Primary_Department_id',
                $departmentId
            )
        )
        ->count();


    // Late Today
    $lateToday = Attendance::whereDate(
        'Date',
        today()
    )
        ->whereNotNull('check_in')
        ->whereTime(
            'check_in',
            '>',
            '09:00:00'
        )
        ->whereHas(
            'employee',
            fn ($q) =>
            $q->where(
                'Primary_Department_id',
                $departmentId
            )
        )
        ->count();


    // Leave Today
    $leaveToday = LeaveRequest::whereDate(
        'start_date',
        '<=',
        today()
    )
        ->whereDate(
            'end_date',
            '>=',
            today()
        )
        ->whereHas(
            'employee',
            fn ($q) =>
            $q->where(
                'Primary_Department_id',
                $departmentId
            )
        )
        ->count();


    return view(
        'MD.MDEmployee',
        compact(
            'employees',
            'totalEmployee',
            'presentToday',
            'lateToday',
            'leaveToday',
            'search',
            'status',
            'roles',
            'roleId'
        )
    );
}

    // =========================
    // Employee Detail
    // =========================

    public function MDEmployeeDetail(Request $request, $id)
    {
        $departmentId = $this->departmentId();

        // ตรวจสอบว่าพนักงานอยู่ใน Department นี้จริง
        $employee = Employee::where('idEmployee', $id)
            ->where(
                'Primary_Department_id',
                $departmentId
            )
            ->firstOrFail();

        // เลือกช่วงเวลา
        $period = $request->period ?? 'month';

        // กำหนดวันที่เริ่มต้นและวันที่สิ้นสุด
        if ($period == 'week') {

            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();

        } elseif ($period == '6months') {

            $startDate = Carbon::now()
                ->subMonths(6)
                ->startOfDay();

            $endDate = Carbon::now()->endOfDay();

        } else {

            // ค่าเริ่มต้น = เดือน
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        }

        // =========================
        // Attendance
        // =========================

        $attendances = Attendance::where(
            'idEmployee',
            $id
        )
            ->whereBetween(
                'Date',
                [$startDate, $endDate]
            )
            ->orderByDesc('Date')
            ->get();
        $attendances->each(function (Attendance $attendance): void {
            $attendance->date_display = $attendance->Date
                ? Carbon::parse($attendance->Date)->format('d/m/Y')
                : '-';
        });

        // จำนวนวันที่มา
        $totalPresent = $attendances
            ->whereNotNull('check_in')
            ->count();

        // จำนวนวันที่สาย
        $totalLate = $attendances
            ->whereNotNull('check_in')
            ->filter(function ($attendance) {

                return $attendance->check_in > '09:00:00';

            })
            ->count();

        // =========================
        // Leave Request
        // =========================

        $leaveRequests = LeaveRequest::where(
            'idEmployee',
            $id
        )
            ->where(function ($query) use (
                $startDate,
                $endDate
            ) {

                $query
                    ->whereDate(
                        'start_date',
                        '<=',
                        $endDate
                    )
                    ->whereDate(
                        'end_date',
                        '>=',
                        $startDate
                    );

            })
            ->get();

        // นับจำนวนวันลา
        $leaveDates = collect();

        foreach ($leaveRequests as $leave) {

            $leaveStart = Carbon::parse(
                $leave->start_date
            );

            $leaveEnd = Carbon::parse(
                $leave->end_date
            );

            // จำกัดให้อยู่ในช่วงที่เลือก
            if ($leaveStart < $startDate) {
                $leaveStart = $startDate->copy();
            }

            if ($leaveEnd > $endDate) {
                $leaveEnd = $endDate->copy();
            }

            for (
                $date = $leaveStart->copy();
                $date->lte($leaveEnd);
                $date->addDay()
            ) {

                $leaveDates->push(
                    $date->format('Y-m-d')
                );
            }
        }

        $leaveDates = $leaveDates->unique();

        $totalLeave = $leaveDates->count();

        // =========================
        // Present Dates
        // =========================

        $presentDates = $attendances
            ->whereNotNull('check_in')
            ->map(function ($attendance) {

                return Carbon::parse(
                    $attendance->Date
                )->format('Y-m-d');

            })
            ->unique();

        // =========================
        // Working Days
        // จันทร์ - ศุกร์
        // =========================

        $workingDays = 0;

        for (
            $date = $startDate->copy();
            $date->lte($endDate);
            $date->addDay()
        ) {

            if ($date->isWeekday()) {
                $workingDays++;
            }
        }

        // =========================
        // Absent
        // =========================

        $totalAbsent =
            $workingDays
            - $presentDates->count()
            - $leaveDates->count();

        // ป้องกันไม่ให้ติดลบ
        if ($totalAbsent < 0) {
            $totalAbsent = 0;
        }

        return view(
            'MD.MDEmployeeDetail',
            compact(
                'employee',
                'attendances',
                'totalPresent',
                'totalLate',
                'totalLeave',
                'totalAbsent',
                'period'
            )
        );
    }

public function MDEmployeeInfo($id)
{
    $departmentId = $this->departmentId();

    $employee = Employee::where('idEmployee', $id)
        ->where('Primary_Department_id', $departmentId)
        ->firstOrFail();

    return view(
        'MD.MDEmployeeInfo',
        compact('employee')
    );
}

}
