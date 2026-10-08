<?php

namespace App\Http\Controllers;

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

class MDcontroller
{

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

    public function MDEmployee(Request $request)
    {
        $departmentId = $this->departmentId();

        $search = trim($request->search ?? '');
        $Status = $request->Status ?? 'all';

        $query = Employee::with('role')
            ->where('Primary_Department_id', $departmentId);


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


        // =========================
        // Filter Status
        // =========================

        // On Time
        if ($Status == 'on_time') {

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
        elseif ($Status == 'late') {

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
        elseif ($Status == 'leave') {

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
        elseif ($Status == 'absent') {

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
                'Status'
            )
        );
    }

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

            $totalMembers = Member::whereHas(
                'team',
                fn ($q) =>
                $q->where(
                    'Department_idDepartment',
                    $departmentId
                )
            )->count();

            $totalProject = ProjectTeam::whereHas(
                'team',
                fn ($q) =>
                $q->where(
                    'Department_idDepartment',
                    $departmentId
                )
            )
                ->distinct('Project_idProject')
                ->count('Project_idProject');

            $totalLeaders = Team::where(
                'Department_idDepartment',
                $departmentId
            )
                ->distinct('Employee_idLeader')
                ->count('Employee_idLeader');

            return view(
                'MD.MDTeam',
                compact(
                    'teams',
                    'totalteam',
                    'totalMembers',
                    'totalProject',
                    'totalLeaders',
                    'search'
                )
            );
        }

    public function MDCreateTeam()
        {
            $departmentId = $this->departmentId();
            $employees = Employee::where(
                'Primary_Department_id',
                $departmentId
            )
            ->orderBy('Employee_Fname')
            ->get();
            

            return view(
                'MD.MDCreateTeam',
                compact('employees')
                );
        }

    public function MDTeamStore(Request $request)
        {
            $departmentId = $this->departmentId();

            $data = $request->validate([
                'TeamName' => 'required|string|max:255',
                'Employee_idLeader' => 'required|exists:Employee,idEmployee',
                'members' => 'nullable|array',
                'members.*' => 'exists:Employee,idEmployee',
            ]);

            $leader = Employee::where(
                'idEmployee',
                $data['Employee_idLeader']
            )
                ->where(
                    'Primary_Department_id',
                    $departmentId
                )
                ->firstOrFail();

            DB::transaction(function () use (
                $data,
                $departmentId
            ) {

                $team = Team::create([
                    'TeamName' => $data['TeamName'],
                    'Department_idDepartment' => $departmentId,
                    'Employee_idLeader' => $data['Employee_idLeader'],
                ]);

                $members = $data['members'] ?? [];

                if (!in_array(
                    $data['Employee_idLeader'],
                    $members
                )) {

                    $members[] =
                        $data['Employee_idLeader'];
                }

                foreach (
                    array_unique($members)
                    as $employeeId
                ) {

                    Member::create([
                        'Employee_idEmployee' => $employeeId,
                        'Team_idTeam' => $team->idTeam,
                        'Joined_at' => today(),
                        'Is_primary' =>
                            $employeeId ===
                            $data['Employee_idLeader']
                            ? 1
                            : 0,
                    ]);
                }
            });

            return redirect()
                ->route('MDTeam')
                ->with(
                    'success',
                    'Team created successfully.'
                );
        }

    public function MDProject(Request $request)
        {
            $departmentId = $this->departmentId();

            $search = trim($request->search ?? '');
            $Status = $request->Status ?? '';

            $query = Project::with([
                'responsible',
                'projectTeams.team'
            ])
                ->whereHas(
                    'projectTeams.team',
                    fn ($q) =>
                    $q->where(
                        'Department_idDepartment',
                        $departmentId
                    )
                );

            if ($search !== '') {

                $query->where(function ($q) use ($search) {

                    $q->where(
                        'Project_name',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'idProject',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhereHas(
                        'responsible',
                        function ($employee) use ($search) {

                            $employee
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

            if ($Status !== '') {
                $query->where(
                    'Status',
                    $Status
                );
            }

            $projects = $query
                ->orderByDesc('idProject')
                ->paginate(10);

            $departmentProjects = Project::whereHas(
                'projectTeams.team',
                fn ($q) =>
                $q->where(
                    'Department_idDepartment',
                    $departmentId
                )
            );

            $totalProject =
                (clone $departmentProjects)->count();

            $inProgress =
                (clone $departmentProjects)
                    ->where(
                        'Status',
                        'In Progress'
                    )
                    ->count();

            $underReview =
                (clone $departmentProjects)
                    ->where(
                        'Status',
                        'Review'
                    )
                    ->count();

            $completed =
                (clone $departmentProjects)
                    ->where(
                        'Status',
                        'Completed'
                    )
                    ->count();

            return view(
                'MD.MDProject',
                compact(
                    'projects',
                    'totalProject',
                    'inProgress',
                    'underReview',
                    'completed',
                    'search',
                    'Status'
                )
            );
        }

    public function MDCreateProject()
        {
            $departmentId = $this->departmentId();
            
            $teams = Team::where(
                'Department_idDepartment',
                $departmentId
            )
                ->orderBy('TeamName')
                ->get();

            $employees = Employee::where(
                'Primary_Department_id',
                $departmentId
            )
                ->orderBy('Employee_Fname')
                ->get();

            return view(
                'MD.MDCreateProject',
                compact(
                    'teams',
                    'employees'
                )
            );
        }

    public function MDProjectStore(Request $request)
        {
            $departmentId = $this->departmentId();

            $data = $request->validate([
                'Project_name' =>
                    'required|string|max:255',

                'Status' =>
                    'nullable|string|max:45',

                'Description' =>
                    'nullable|string|max:500',

                'Deadline' =>
                    'nullable|date',

                'ProjectleaderByEmployee_idEmployee' =>
                    'required|exists:Employee,idEmployee',

                'Team_idTeam' =>
                    'required|exists:Team,idTeam',
            ]);

            // ตรวจสอบว่า Employee อยู่ใน Department นี้
            Employee::where(
                'idEmployee',
                $data['ProjectleaderByEmployee_idEmployee']
            )
                ->where(
                    'Primary_Department_id',
                    $departmentId
                )
                ->firstOrFail();

            // ตรวจสอบว่า Team อยู่ใน Department นี้
            Team::where(
                'idTeam',
                $data['Team_idTeam']
            )
                ->where(
                    'Department_idDepartment',
                    $departmentId
                )
                ->firstOrFail();

            DB::transaction(function () use ($data) {

                $project = Project::create([
                    'Project_name' =>
                        $data['Project_name'],

                    'Status' =>
                        $data['Status'] ?? 'In Progress',

                    'Description' =>
                        $data['Description'] ?? null,

                    'Deadline' =>
                        $data['Deadline'] ?? null,

                    'responsible_idEmployee' =>
                        $data['ProjectleaderByEmployee_idEmployee'],
                    'ProjectleaderByEmployee_idEmployee' =>
                        $data['ProjectleaderByEmployee_idEmployee'],
                ]);

                ProjectTeam::create([
                    'Project_idProject' =>
                        $project->idProject,

                    'Team_idTeam' =>
                        $data['Team_idTeam'],

                    'Responsibility_type' =>
                        'Main Team',

                    'Start_date' =>
                        today(),
                ]);
            });

            return redirect()
                ->route('MDProject')
                ->with(
                    'success',
                    'Project created successfully.'
                );
        }

    public function MDTeamDetail($id)
    {
        $departmentId = $this->departmentId();

        $team = Team::with([
            'leader',
            'members.employee',
            'projectTeams.project'
        ])
        ->where('idTeam', $id)
        ->where('Department_idDepartment', $departmentId)
        ->firstOrFail();

        return view('MD.MDTeamDetail', compact('team'));
    }

    public function MDProjectDetail($id)
    {
        $departmentId = $this->departmentId();

        $project = Project::with([
            'projectLeader',
            'projectTeams.team',
            'tasks'
        ])
        ->where('idProject', $id)
        ->whereHas('projectTeams.team', function ($query) use ($departmentId) {
            $query->where(
                'Department_idDepartment',
                $departmentId
            );
        })
        ->firstOrFail();


        // Employee ใน Department เดียวกัน
        $employees = Employee::where(
            'Primary_Department_id',
            $departmentId
        )
        ->orderBy('Employee_Fname')
        ->get();


        // Team ใน Department เดียวกัน
        $teams = Team::where(
            'Department_idDepartment',
            $departmentId
        )
        ->orderBy('TeamName')
        ->get();


        // Main Team ของ Project
        $currentTeam = $project->projectTeams
            ->where(
                'Responsibility_type',
                'Main Team'
            )
            ->first();


        return view(
            'MD.MDProjectDetail',
            compact(
                'project',
                'employees',
                'teams',
                'currentTeam'
            )
        );
    }

    public function MDProjectUpdate(
        Request $request,
        $id
    ) {
        $departmentId = $this->departmentId();


        /*
        |--------------------------------------------------------------------------
        | ตรวจสอบ Project
        |--------------------------------------------------------------------------
        */

        $project = Project::where(
            'idProject',
            $id
        )
        ->whereHas(
            'projectTeams.team',
            function ($query) use ($departmentId) {

                $query->where(
                    'Department_idDepartment',
                    $departmentId
                );

            }
        )
        ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Validate
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'Project_name' =>
                'required|string|max:255',

            'Status' =>
                'nullable|string|max:45',

            'Description' =>
                'nullable|string|max:500',

            'Deadline' =>
                'nullable|date',

            'ProjectleaderByEmployee_idEmployee' =>
                'required|exists:Employee,idEmployee',

            'Team_idTeam' =>
                'required|exists:Team,idTeam',

        ]);


        /*
        |--------------------------------------------------------------------------
        | ตรวจสอบ Employee
        |--------------------------------------------------------------------------
        */

        Employee::where(
            'idEmployee',
            $data['ProjectleaderByEmployee_idEmployee']
        )
        ->where(
            'Primary_Department_id',
            $departmentId
        )
        ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | ตรวจสอบ Team
        |--------------------------------------------------------------------------
        */

        Team::where(
            'idTeam',
            $data['Team_idTeam']
        )
        ->where(
            'Department_idDepartment',
            $departmentId
        )
        ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $project,
            $data
        ) {

            $project->update([

                'Project_name' =>
                    $data['Project_name'],

                'Status' =>
                    $data['Status'] ?? 'In Progress',

                'Description' =>
                    $data['Description'] ?? null,

                'Deadline' =>
                    $data['Deadline'] ?? null,

                'responsible_idEmployee' =>
                    $data['ProjectleaderByEmployee_idEmployee'],

                'ProjectleaderByEmployee_idEmployee' =>
                    $data['ProjectleaderByEmployee_idEmployee'],

            ]);


            /*
            |--------------------------------------------------------------------------
            | Update Main Team
            |--------------------------------------------------------------------------
            */

            $projectTeam = $project->projectTeams()
                ->where(
                    'Responsibility_type',
                    'Main Team'
                )
                ->first();


            if ($projectTeam) {

                $projectTeam->update([

                    'Team_idTeam' =>
                        $data['Team_idTeam'],

                ]);

            } else {

                ProjectTeam::create([

                    'Project_idProject' =>
                        $project->idProject,

                    'Team_idTeam' =>
                        $data['Team_idTeam'],

                    'Responsibility_type' =>
                        'Main Team',

                    'Start_date' =>
                        today(),

                ]);

            }

        });


        return redirect()
            ->route(
                'MDProjectDetail',
                ['id' => $project->idProject]
            )
            ->with(
                'success',
                'Project updated successfully.'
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
