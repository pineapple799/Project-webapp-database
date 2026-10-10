<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Concerns\ResolvesDepartment;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Member;
use App\Models\Project;
use App\Models\ProjectTeam;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class MDcontroller
{
use ResolvesDepartment;
    private function departmentId()
        {
            return Auth::user()->Primary_Department_id;
        }

    public function dashboard(Request $request)
    {
        $departmentId = $this->departmentId();

        // รับค่าจาก Search
        $search = $request->input('search');
        $Status = $request->input('Status', 'all');


        /*
        |--------------------------------------------------------------------------
        | Total Employee
        |--------------------------------------------------------------------------
        */

        $totalEmployee = Employee::where(
    $query = Attendance::with('employee')
        ->whereHas('employee', function ($q) use ($departmentId) {
            $q->where(
                'Primary_Department_id',
                $departmentId
            )->where('idEmployee', '!=', Auth::user()->idEmployee);
        });


    // Search
    if (!empty($search)) {

        $query->whereHas('employee', function ($q) use ($search) {

            $q->where('Employee_Fname', 'like', '%' . $search . '%')
              ->orWhere('Employee_Lname', 'like', '%' . $search . '%')
              ->orWhere('idEmployee', 'like', '%' . $search . '%')
              ->orWhere('email', 'like', '%' . $search . '%');

        });

    }


    // Status
    if ($status === 'on_time') {

        $query->whereNotNull('check_in')
              ->whereTime('check_in', '<=', '09:00:00');

    } elseif ($status === 'late') {

        $query->whereNotNull('check_in')
              ->whereTime('check_in', '>', '09:00:00');

    } elseif ($status === 'absent') {

        $query->whereNull('check_in');

    }


    $attendances = $query
        ->orderByDesc('Date')
        ->orderByDesc('idAttendance')
        ->take(10)
        ->get();
    $attendances->each(function (Attendance $attendance): void {
        $attendance->date_display = $attendance->Date
            ? Carbon::parse($attendance->Date)->format('d/m/Y')
            : '-';
    });


    /*
    |--------------------------------------------------------------------------
    | On Time Today
    |--------------------------------------------------------------------------
    */

    $onTimeToday = Attendance::whereDate('Date', today())
        ->whereHas('employee', function ($q) use ($departmentId) {
            $q->where(
                'Primary_Department_id',
                $departmentId
            )->where('idEmployee', '!=', Auth::user()->idEmployee);
        })
        ->whereNotNull('check_in')
        ->whereTime('check_in', '<=', '09:00:00')
        ->count();


    /*
    |--------------------------------------------------------------------------
    | Late Today
    |--------------------------------------------------------------------------
    */

    $totalLate = Attendance::whereDate('Date', today())
        ->whereHas('employee', function ($q) use ($departmentId) {
            $q->where(
                'Primary_Department_id',
                $departmentId
            )->where('idEmployee', '!=', Auth::user()->idEmployee);
        })
        ->whereNotNull('check_in')
        ->whereTime('check_in', '>', '09:00:00')
        ->count();


    /*
    |--------------------------------------------------------------------------
    | Leave
    |--------------------------------------------------------------------------
    */

    $leave = LeaveRequest::whereHas('employee', function ($q) use ($departmentId) {
        $q->where(
            'Primary_Department_id',
            $departmentId
        );
    })->count();


    /*
    |--------------------------------------------------------------------------
    | Return Dashboard
    |--------------------------------------------------------------------------
    */

    return view(
        'MD.MdDashboard',
        compact(
            'totalEmployee',
            'onTimeToday',
            'totalLate',
            'leave',
            'attendances',
            'search',
            'status'
        )
    );
}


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

    // =========================
    // Leave
    // =========================

    public function MDLeave()
    {
        $departmentId = $this->departmentId();

        $leaveRequests = LeaveRequest::with('employee')
            ->whereHas(
                'employee',
                fn ($q) =>
                $q->where(
                    'Primary_Department_id',
                    $departmentId
                )
            )
            ->orderByDesc('idLeaveRequest')
            ->get();

        return view(
            'MD.MDLeave',
            compact('leaveRequests')
        );
    }

    // =========================
    // Team
    // =========================

    public function MDTeam(Request $request)
    {
        $departmentId = $this->departmentId();

        $search = trim($request->search ?? '');

        $query = Team::with('leader')
            ->withCount([
                'members',
                'projectTeams'
            ])
            ->where(
                'Department_idDepartment',
                $departmentId
            );

        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where(
                    'TeamName',
                    'like',
                    "%{$search}%"
                )
                ->orWhereHas(
                    'leader',
                    function ($leader) use ($search) {

                        $leader
                            ->where(
                                'Employee_Fname',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'Employee_Lname',
                                'like',
                                "%{$search}%"
                            );
                    }
                );
            });
        }

        $teams = $query
            ->orderBy('TeamName')
            ->paginate(10);

        $totalteam = Team::where(
            'Department_idDepartment',
            $departmentId
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Attendance
        |--------------------------------------------------------------------------
        */

        $query = Attendance::with('employee')
            ->whereHas('employee', function ($q) use ($departmentId) {
                $q->where(
                    'Primary_Department_id',
                    $departmentId
                );
            });


        // Search
        if (!empty($search)) {

            $query->whereHas('employee', function ($q) use ($search) {

                $q->where('Employee_Fname', 'like', '%' . $search . '%')
                ->orWhere('Employee_Lname', 'like', '%' . $search . '%')
                ->orWhere('idEmployee', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%');

            });

        }


        // Status
        if ($Status === 'on_time') {

            $query->whereNotNull('check_in')
                  ->whereTime('check_in', '<=', '09:00:00');

        } elseif ($Status === 'late') {

            $query->whereNotNull('check_in')
                  ->whereTime('check_in', '>', '09:00:00');

        } elseif ($Status === 'absent') {

            $query->whereNull('check_in');

        }


        $attendances = $query
            ->orderByDesc('Date')
            ->orderByDesc('idAttendance')
            ->take(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | On Time Today
        |--------------------------------------------------------------------------
        */

        $onTimeToday = Attendance::whereDate('Date', today())
            ->whereHas('employee', function ($q) use ($departmentId) {
                $q->where(
                    'Primary_Department_id',
                    $departmentId
                );
            })
            ->whereNotNull('check_in')
            ->whereTime('check_in', '<=', '09:00:00')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Late Today
        |--------------------------------------------------------------------------
        */

        $totalLate = Attendance::whereDate('Date', today())
            ->whereHas('employee', function ($q) use ($departmentId) {
                $q->where(
                    'Primary_Department_id',
                    $departmentId
                );
            })
            ->whereNotNull('check_in')
            ->whereTime('check_in', '>', '09:00:00')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Leave
        |--------------------------------------------------------------------------
        */

        $leave = LeaveRequest::whereHas('employee', function ($q) use ($departmentId) {
            $q->where(
                'Primary_Department_id',
                $departmentId
            );
        })->count();


        /*
        |--------------------------------------------------------------------------
        | Return Dashboard
        |--------------------------------------------------------------------------
        */

        return view(
            'MD.MdDashboard',
            compact(
                'totalEmployee',
                'onTimeToday',
                'totalLate',
                'leave',
                'attendances',
                'search',
                'Status'
            )
        );
    }

}
