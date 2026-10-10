<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesDepartment;
use App\Models\Employee;
use App\Models\Member;
use App\Models\ProjectTeam;
use App\Models\Team;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MDTeamController extends Controller
{
    use ResolvesDepartment;

    public function MDTeam(Request $request)
    {
        $departmentId = $this->departmentId();

        $search = trim($request->search ?? '');

        $query = Team::with('leader')
            ->withCount([
                'members' => fn ($members) => $members->whereColumn(
                    'Member.Employee_idEmployee',
                    '!=',
                    'Team.Employee_idLeader'
                ),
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
                ->orWhere(
                    'idTeam',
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

        $employees = Employee::with('role')->where(
            'Primary_Department_id',
            $departmentId
        )
            ->orderBy('Employee_Fname')
            ->get();
        $teamLeaders = $employees->filter(
            fn (Employee $employee) => $employee->role?->Role_name === 'Team Leader'
        );

        return view(
            'MD.MDCreateTeam',
            compact('employees', 'teamLeaders')
        );
    }

    // =========================
    // Store Team
    // =========================

    public function MDTeamStore(Request $request)
    {
        $departmentId = $this->departmentId();

        $data = $request->validate([
            'TeamName' => ['required', 'string', 'max:45', 'regex:/^[\pL\pN\s&]+$/u'],
            'Employee_idLeader' => 'required|exists:Employee,idEmployee',
            'members' => 'nullable|array',
            'members.*' => 'exists:Employee,idEmployee',
        ]);

        $this->validatedTeamLeader($data['Employee_idLeader'], $departmentId);
        $members = $this->validatedTeamMembers(
            $data['members'] ?? [],
            $data['Employee_idLeader'],
            $departmentId
        );

        DB::transaction(function () use (
            $data,
            $departmentId,
            $members
        ) {

            $team = Team::create([
                'TeamName' => $data['TeamName'],
                'Department_idDepartment' => $departmentId,
                'Employee_idLeader' => $data['Employee_idLeader'],
            ]);

            foreach ($members as $employeeId) {
                Member::create([
                    'Employee_idEmployee' => $employeeId,
                    'Team_idTeam' => $team->idTeam,
                    'Joined_at' => today(),
                    'Is_primary' => 0,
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
    public function MDTeamEdit(string $id)
    {
        $departmentId = $this->departmentId();
        $team = Team::where('idTeam', $id)
            ->where('Department_idDepartment', $departmentId)
            ->firstOrFail();

        $team->setRelation(
            'members',
            $team->members()
                ->where('Employee_idEmployee', '!=', $team->Employee_idLeader)
                ->get()
        );

        $employees = Employee::with('role')
            ->where('Primary_Department_id', $departmentId)
            ->orderBy('Employee_Fname')
            ->get();
        $teamLeaders = $employees->filter(
            fn (Employee $employee) => $employee->role?->Role_name === 'Team Leader'
        );

        return view('MD.MDTeamEdit', compact('team', 'employees', 'teamLeaders'));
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

    $team->setRelation(
        'members',
        $team->members
            ->reject(fn (Member $member) => $member->Employee_idEmployee === $team->Employee_idLeader)
            ->values()
    );

    $team->projectTeams->each(function (ProjectTeam $projectTeam): void {
        $projectTeam->deadline_display = $projectTeam->project?->Deadline
            ? Carbon::parse($projectTeam->project->Deadline)->format('d/m/Y')
            : '-';
    });

    return view('MD.MDTeamDetail', compact('team'));
}

    public function MDTeamUpdate(Request $request, string $id)
    {
        $departmentId = $this->departmentId();
        $team = Team::where('idTeam', $id)
            ->where('Department_idDepartment', $departmentId)
            ->firstOrFail();

        $data = $request->validate([
            'TeamName' => ['required', 'string', 'max:45', 'regex:/^[\pL\pN\s&]+$/u'],
            'Employee_idLeader' => 'required|exists:Employee,idEmployee',
            'members' => 'nullable|array',
            'members.*' => 'exists:Employee,idEmployee',
        ]);

        $this->validatedTeamLeader($data['Employee_idLeader'], $departmentId);
        $members = $this->validatedTeamMembers(
            $data['members'] ?? [],
            $data['Employee_idLeader'],
            $departmentId
        );

        DB::transaction(function () use ($team, $data, $members): void {
            $team->update([
                'TeamName' => $data['TeamName'],
                'Employee_idLeader' => $data['Employee_idLeader'],
            ]);

            $existingMembers = Member::withTrashed()
                ->where('Team_idTeam', $team->idTeam)
                ->get()
                ->keyBy('Employee_idEmployee');

            foreach ($existingMembers as $employeeId => $member) {
                if (in_array((string) $employeeId, $members, true)) {
                    if ($member->trashed()) {
                        $member->restore();
                    }

                    $member->update(['Left_at' => null, 'Is_primary' => 0]);
                } elseif (! $member->trashed()) {
                    $member->update(['Left_at' => today()]);
                    $member->delete();
                }
            }

            foreach ($members as $employeeId) {
                if (! $existingMembers->has($employeeId)) {
                    Member::create([
                        'Employee_idEmployee' => $employeeId,
                        'Team_idTeam' => $team->idTeam,
                        'Joined_at' => today(),
                        'Is_primary' => 0,
                    ]);
                }
            }
        });

        return redirect()
            ->route('MDTeamEdit', $team->idTeam)
            ->with('success', 'Team details updated successfully.');
    }

    public function MDTeamDelete(string $id)
    {
        $team = Team::where('idTeam', $id)
            ->where('Department_idDepartment', $this->departmentId())
            ->firstOrFail();

        DB::transaction(function () use ($team): void {
            $team->members()->each(function (Member $member): void {
                $member->update(['Left_at' => today()]);
                $member->delete();
            });
            $team->projectTeams()->delete();
            $team->delete();
        });

        return redirect()->route('MDTeam')->with('success', 'Team deleted successfully.');
    }

    private function validatedTeamLeader(string $employeeId, string $departmentId): Employee
    {
        $leader = Employee::with('role')
            ->where('idEmployee', $employeeId)
            ->where('Primary_Department_id', $departmentId)
            ->first();

        if (! $leader || $leader->role?->Role_name !== 'Team Leader') {
            throw ValidationException::withMessages([
                'Employee_idLeader' => 'Select a Team Leader (TL) from your department.',
            ]);
        }

        return $leader;
    }

    /** @param array<int, string> $employeeIds
     *  @return array<int, string>
     */
    private function validatedTeamMembers(array $employeeIds, string $leaderId, string $departmentId): array
    {
        $employeeIds = array_values(array_unique(array_map('strval', $employeeIds)));

        if (in_array($leaderId, $employeeIds, true)) {
            throw ValidationException::withMessages([
                'members' => 'The selected Team Leader cannot also be added as a team member.',
            ]);
        }

        $departmentMemberCount = Employee::whereIn('idEmployee', $employeeIds)
            ->where('Primary_Department_id', $departmentId)
            ->count();

        if ($departmentMemberCount !== count($employeeIds)) {
            throw ValidationException::withMessages([
                'members' => 'Select team members from your department only.',
            ]);
        }

        return $employeeIds;
    }

}
