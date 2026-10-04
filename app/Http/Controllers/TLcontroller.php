<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Project;
use App\Models\Task;
use App\Models\LeaveRequest;
use App\Models\TaskAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TLcontroller extends Controller
{
    //
    public function addTask($idProject)
    {
        $Tasks = Task::where('idProject', $idProject)->orderBy('Weight', 'DESC')->get();
        return view('TeamLeader.TLaddTask', compact('idProject', 'Tasks'));
    }

    public function deleteTask($idTask)
    {
        try {
            $task = Task::findOrFail($idTask);
            $task->delete();
            return redirect()->back()->with('success', 'Task deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something Error: ' . $e->getMessage());
        }
    }

    public function assignTask()
    {
        $user = Auth::user();
        $Projects = Project::where('responsible_idEmployee', $user->idEmployee)->get();
        ;
        return view('TeamLeader.TLassignTask', compact('Projects'));
    }

    public function assignToEmp($idProject)
    {
        $Tasks = Task::where('idProject', $idProject)->orderBy('Weight', 'DESC')->get();
        // $Task_count = $Tasks->count();
        $Project = Project::findOrFail($idProject);

        $Team = Team::where('Employee_idLeader', $Project->responsible_idEmployee)->firstOrFail();
        $Members = Member::where('Team_idTeam', $Team->idTeam)->with('Employee')->get();

        foreach ($Members as $Member) {
            $EmployeeId = $Member->Employee->idEmployee;
            $Assignments = TaskAssignment::where('Employee_idEmployee',$EmployeeId)->with('Task')->get();
            $Member->task_count = $Assignments->count();
            
            $workload = 0;
            foreach ($Assignments as $Assignment) {
                $workload += $Assignment->Task->Weight ?? 0;
            }
            $Member->workload = $workload;
        }
        return view('TeamLeader.TLassignToEmp', compact('Tasks', 'Members'));
    }



    
    public function myProject()
    {
        $user = Auth::user();
        $Projects = Project::where('responsible_idEmployee', $user->idEmployee)->get();
        ;
        $In_progress_count = 0;
        $Pending_count = 0;
        $Completed_count = 0;

        foreach ($Projects as $Project) {
            if ($Project->status == "Pending") {
                $Pending_count += 1;
            }

            if ($Project->status == "In Progress") {
                $In_progress_count += 1;
            }

            if ($Project->status == "Completed") {
                $Completed_count += 1;
            }

        }

        return view('TeamLeader.TLmyProject', compact('Projects', 'In_progress_count', 'Completed_count', 'Pending_count'));
    }


    public function TL_store(Request $request)
    {
        try {
            $validated = $request->validate([
                'tasks' => 'required|array|min:1',
                'tasks.*.task_name' => 'required|string|max:45',
                'tasks.*.description' => 'required|string|max:255',
                'tasks.*.weight' => 'required|min:0|max:100',
            ]);

            $existingWeight = Task::where('idProject', $request->idProject)->sum('weight');
            $newWeight = collect($validated['tasks'])->sum('weight');
            $totalWeight = $existingWeight + $newWeight;

            if ($totalWeight > 100) {
                return redirect()->back()->withInput()->withErrors(['tasks' => "Weight > 100% ({$totalWeight}%)"]);
            }

            DB::beginTransaction();

            foreach ($validated['tasks'] as $taskData) {
                $Tasks = new Task();
                $lastNumber_T = Task::selectRaw("MAX(CAST(SUBSTR(idTask, 3) AS INTEGER)) as max_number")->value('max_number');
                $number_T = ($lastNumber_T ?? 0) + 1;
                $Tasks->idTask = 'TK' . str_pad($number_T, 4, '0', STR_PAD_LEFT);

                $Tasks->idProject = $request->idProject;
                $Tasks->NameTask = $taskData['task_name'];
                $Tasks->Status = 'Pending';
                $Tasks->Description = $taskData['description'];
                $Tasks->Weight = $taskData['weight'];

                $Tasks->save();
            }

            DB::commit();
            return redirect()->route('TLmyProject')->with('success', 'Create Project Success');

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Something Error: ' . $e->getMessage());
        }
    }


    public function assign_store(Request $request)
    {
        try {
            $validated = $request->validate([
                'task_id' => 'required',
                'employees' => 'required|array',
                'employees.*' => 'exists:Employee,idEmployee',
            ]);

            DB::beginTransaction();

            foreach ($validated['employees'] as $employee) {
                $TaskAssignment = new TaskAssignMent;

                $lastNumber_T = TaskAssignMent::selectRaw("MAX(CAST(SUBSTR(idTaskAssignment, 3) AS INTEGER)) as max_number")->value('max_number');
                $number_T = ($lastNumber_T ?? 0) + 1;
                $TaskAssignment->idTaskAssignment = 'TA' . str_pad($number_T, 4, '0', STR_PAD_LEFT);
                $TaskAssignment->Task_idTask = $validated['task_id'];
                $TaskAssignment->Employee_idEmployee = $employee;

                $TaskAssignment->save();

            }

            Task::where('idTask', $validated['task_id'])->update(['Status' => 'In Progress']);
            DB::commit();
            return redirect()->route('TLassignTask')->with('success', 'AssignTask Success');

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Something Error: ' . $e->getMessage());
        }
    }






    public function dashboard()
    {
        $user = Auth::user();
        $leader_member = Team::where('Employee_idLeader', $user->idEmployee)->first();
        if ($leader_member == null) {
            abort(403, 'Not Found');
        }

        $team_id = $leader_member->idTeam;
        $members = Member::where('Team_idTeam', $team_id)->with('Employee.attendances')->get();
        $member_all_count = Member::where('Team_idTeam', $team_id)->count();
        $member_today_count = Member::where('Team_idTeam', $team_id)->whereHas('Employee.attendances', function ($query) {
            $query->whereDate('date', today())->whereTime('check_in', '<=', '09:00:00');
        })->count();

        $member_late_count = Member::where('Team_idTeam', $team_id)->whereHas('Employee.attendances', function ($query) {
            $query->whereDate('date', today())->whereTime('check_in', '>', '09:00:00');
        })->count();

        $members_today = [];
        foreach ($members as $member) {
            $employee_id = $member->employee->idEmployee;
            $attendance = Attendance::where('idEmployee', $employee_id)->whereDate('date', today())->first();
            if ($attendance != null) {
                $members_today[] = $member;
            }
        }

        $Projects = Project::where('responsible_idEmployee', $user->idEmployee)->with('tasks')->get();
        $totalTasks = 0;
        $completedTasks = 0;
        foreach ($Projects as $project) {
            $total = $project->tasks->count();
            $completed = $project->tasks->where('Status', 'Completed')->count();
            $totalWeight = $project->tasks->sum('Weight');
            $completedWeight = $project->tasks->where('Status', 'Completed')->sum('Weight');
            $project->progress = $totalWeight > 0 ? round(($completedWeight / $totalWeight) * 100, 2) : 0;
            $totalTasks += $total;
            $completedTasks += $completed;

            if ($project->progress == 100) {
                Project::where('idProject', $project->idProject)->update(['status' => 'Completed']);
            }

        }
        $pendingTasks = $totalTasks - $completedTasks;
        return view('TeamLeader.TLDashboard', compact('members', 'members_today', 'member_all_count', 'member_today_count', 'member_late_count', 'pendingTasks', 'Projects'));
    }
}