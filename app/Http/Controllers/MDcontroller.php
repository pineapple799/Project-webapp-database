<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesDepartment;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class MDcontroller extends Controller
{
    use ResolvesDepartment;

   public function dashboard(Request $request)
{
    $departmentId = $this->departmentId();

    // รับค่าจาก Search
    $search = $request->input('search');
    $status = $request->input('status', 'all');

    /*
    |--------------------------------------------------------------------------
    | Total Employee
    |--------------------------------------------------------------------------
    */

    $totalEmployee = Employee::where(
        'Primary_Department_id',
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
