<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Team;
use App\Models\ProjectTeam;
use Illuminate\Support\Facades\Auth;

class MDcontroller extends Controller
{
    public function dashboard()
    {
        $employee = Auth::user();

        $departmentId = $employee->Department_idDepartment;

        // พนักงานทั้งหมดใน Department
        $totalEmployee = Employee::where(
            'Department_idDepartment',
            $departmentId
        )->count();

        // Attendance ของพนักงานใน Department
        $attendances = Attendance::with('employee')
            ->whereHas('employee', function ($query) use ($departmentId) {
                $query->where(
                    'Department_idDepartment',
                    $departmentId
                );
            })
            ->orderBy('Date', 'desc')
            ->get();

        // จำนวนมาทำงานตรงเวลา
        $onTimeToday = Attendance::whereDate('Date', today())
            ->whereHas('employee', function ($query) use ($departmentId) {
                $query->where(
                    'Department_idDepartment',
                    $departmentId
                );
            })
            ->whereNotNull('check_in')
            ->whereTime('check_in', '<=', '09:00:00')
            ->count();

        // จำนวนมาสาย
        $totalLate = Attendance::whereHas('employee', function ($query) use ($departmentId) {
                $query->where(
                    'Department_idDepartment',
                    $departmentId
                );
            })
            ->whereNotNull('check_in')
            ->whereTime('check_in', '>', '09:00:00')
            ->count();

        // จำนวนคำขอลาที่เกี่ยวข้องกับพนักงานใน Department
        $leave = LeaveRequest::whereHas('employee', function ($query) use ($departmentId) {
                $query->where(
                    'Department_idDepartment',
                    $departmentId
                );
            })
            ->count();

        return view('MD.MdDashboard', compact(
            'totalEmployee',
            'onTimeToday',
            'totalLate',
            'leave',
            'attendances'
        ));
    }

    public function MDEmployee()
    {
        $employee = Auth::user();

        $departmentId = $employee->Primary_Department_id;

        $totalEmployee = Employee::where(
            'Primary_Department_id',
            $departmentId
        )->count();
         $attendances = Attendance::with(['employee.department'])
        ->whereHas('employee', function ($query) use ($departmentId) {
            $query->where(
                'Primary_Department_id',
                $departmentId
            );
        })
        ->orderBy('Date', 'desc')
        ->get();

        return view('MD.MDEmployee', compact(
            'totalEmployee',
            'attendances'
        ));
    }

    public function MDLeave()
    {
        return view('MD.MdDashboard');
    }

    public function MDTeamandMDProject()
    {
        $employee = Auth::user();

        $departmentId = $employee->Primary_Department_id;

        $totalteam = Team::where(
            'Department_idDepartment',
            $departmentId
        )->count();

        $totalProject = ProjectTeam::whereHas('team', function ($query) use ($departmentId) {
            $query->where(
                'Department_idDepartment',
                $departmentId
            );
        })
        ->count('Project_idProject');

        $projects = ProjectTeam::with(['team','project'])
        ->whereHas('team', function ($query) use ($departmentId) {
            $query->where(
                'Department_idDepartment',
                $departmentId
            );
        })
        ->orderBy('Project_idProject', 'desc')
        ->get();

        return view('MD.MDTeam', compact(
            'totalteam','totalProject','projects'
        ));
    }
}