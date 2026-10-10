<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesDepartment;
use App\Models\Employee;
use App\Models\Project;
use App\Models\ProjectTeam;
use App\Models\Team;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MDProjectController extends Controller
{
    use ResolvesDepartment;

    public function MDProject(Request $request)
    {
        $departmentId = $this->departmentId();

        $search = trim($request->search ?? '');
        $status = $request->status ?? '';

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

        if ($status !== '') {
            $query->where(
                'Status',
                $status
            );
        }

        $projects = $query
            ->orderByDesc('idProject')
            ->paginate(10);
        $projects->getCollection()->each(function (Project $project): void {
            $project->deadline_display = $project->Deadline
                ? Carbon::parse($project->Deadline)->format('d/m/Y')
                : '-';
        });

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
                'status'
            )
        );
    }

    // =========================
    // Create Project
    // =========================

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

    // =========================
    // Store Project
    // =========================

    public function MDProjectStore(Request $request)
    {
        $departmentId = $this->departmentId();

        $data = $request->validate([
            'Project_name' =>
                'required|string|max:255',

            'type_Project' =>
                'nullable|string|max:255',

            'Status' =>
                'nullable|string|max:45',

            'Description' =>
                'nullable|string|max:500',

            'Deadline' =>
                'nullable|date|after_or_equal:today',

            'ProjectleaderByEmployee' =>
                'required|exists:Employee,idEmployee',

            'Team_idTeam' =>
                'required|exists:Team,idTeam',
        ]);

        // ตรวจสอบว่า Employee อยู่ใน Department นี้
        Employee::where(
            'idEmployee',
            $data['ProjectleaderByEmployee']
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

                'type_Project' =>
                    $data['type_Project'] ?? null,

                'Status' =>
                    $data['Status'] ?? 'In Progress',

                'Description' =>
                    $data['Description'] ?? null,

                'Deadline' =>
                    $data['Deadline'] ?? null,

                'ProjectleaderByEmployee_idEmployee' =>
                    $data['ProjectleaderByEmployee'],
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
    $deadlineDisplay = $project->Deadline
        ? Carbon::parse($project->Deadline)->format('d/m/Y')
        : '-';
    $deadlineInputValue = $project->Deadline?->toDateString() ?? '';
    $typeProjectValue = $project->type_Project ?? '';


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
            'deadlineDisplay',
            'deadlineInputValue',
            'typeProjectValue',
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

    $deadlineRules = ['nullable', 'date'];
    $submittedDeadline = $request->input('Deadline');
    $currentDeadline = $project->Deadline?->toDateString();

    if ($submittedDeadline !== $currentDeadline) {
        $deadlineRules[] = 'after_or_equal:today';
    }

    $data = $request->validate([

        'Project_name' =>
            'required|string|max:255',

        'type_Project' =>
            'nullable|string|max:255',

        'Status' =>
            'nullable|string|max:45',

        'Description' =>
            'nullable|string|max:500',

        'Deadline' =>
            $deadlineRules,

        'ProjectleaderByEmployee' =>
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
        $data['ProjectleaderByEmployee']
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

            'type_Project' =>
                $data['type_Project'] ?? null,

            'Status' =>
                $data['Status'] ?? 'In Progress',

            'Description' =>
                $data['Description'] ?? null,

            'Deadline' =>
                $data['Deadline'] ?? null,

            'ProjectleaderByEmployee_idEmployee' =>
                $data['ProjectleaderByEmployee'],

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

public function MDProjectDelete(string $id)
{
    $departmentId = $this->departmentId();

    $project = Project::where('idProject', $id)
        ->whereHas('projectTeams.team', function ($query) use ($departmentId) {
            $query->where('Department_idDepartment', $departmentId);
        })
        ->firstOrFail();

    DB::transaction(function () use ($project): void {
        $project->projectTeams()->get()->each(function (ProjectTeam $projectTeam): void {
            $projectTeam->delete();
        });

        $project->tasks()->get()->each(function ($task): void {
            $task->delete();
        });

        $project->delete();
    });

    return redirect()
        ->route('MDProject')
        ->with('success', 'Project deleted successfully.');
}

}
