<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesDepartment;
use App\Models\Employee;
use App\Models\Member;
use App\Models\ProjectTeam;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MDTeamController extends Controller
{
    use ResolvesDepartment;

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

    // =========================
    // Create Team
    // =========================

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

    // =========================
    // Store Team
    // =========================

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

    // =========================
    // Project
    // =========================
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

}
