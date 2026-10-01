<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Project;
use App\Models\Task;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TLcontroller extends Controller
{
    //
    public function addTask($idProject){
        return view('TeamLeader.TLaddTask', compact('idProject'));
    }

    public function deleteTask($idTask){
        try {
            $task = Task::findOrFail($idTask);
            $task->delete();
            return redirect()->back()->with('success', 'Task deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something Error: ' . $e->getMessage());
        }
    }

    public function assignTask(){
        return view('TeamLeader.TLassignTask');
    }

    public function myProject(){
        $user = Auth::user();
        $Projects = Project::where('responsible_idEmployee', $user->idEmployee)->get();;
        $In_progress_count = 0 ; 
        $Pending_count = 0 ;
        $Completed_count = 0 ; 

        foreach ($Projects as $Project) {
            if($Project -> status == "Pending") {
                $Pending_count += 1 ; 
            }
            
            if($Project -> status == "In Progress") {
                $In_progress_count += 1 ; 
            }

            if($Project -> status == "Completed") {
                $Completed_count += 1 ; 
            }

            }
            
            return view('TeamLeader.TLmyProject', compact('Projects' , 'In_progress_count' , 'Completed_count' , 'Pending_count'));
        }
            

    public function TL_store(Request $request){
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
            return redirect()->route('TLDashboard')->with('success', 'Create Project Success');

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
        }

        if ($project->progress == 100) {
            Project::where('idProject', $project->idProject)->update(['status' => 'Completed']);
        }
        $pendingTasks = $totalTasks - $completedTasks;
        return view('TeamLeader.TLDashboard', compact('members', 'members_today', 'member_all_count', 'member_today_count', 'member_late_count', 'pendingTasks', 'Projects'));
    }
}