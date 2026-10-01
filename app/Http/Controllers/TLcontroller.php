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
    public function assignTask(){
        return view('TeamLeader.TLAssignTask');
    }

    public function addProject(){
        return view('TeamLeader.TLaddProject');
    }

//start
    public function TL_store(Request $request){
        try {
            $validated = $request->validate([
                'project_name' => 'required|string|max:45',
                'description' => 'required|string|max:255',
                'start_date' => 'required|date',
                'deadline' => 'required|date|after_or_equal:start_date',

                'tasks' => 'required|array|min:1',
                'tasks.*.task_name' => 'required|string|max:45',
                'tasks.*.description' => 'required|string|max:255',
                'tasks.*.weight' => 'required|min:0|max:100',
            ]);

            DB::beginTransaction();

            $Projects = new Project();
            $lastNumber_P = Project::selectRaw("MAX(CAST(SUBSTR(idProject, 3) AS INTEGER)) as max_number")->value('max_number');
            $number_P = ($lastNumber_P ?? 0) + 1;
            $Projects->idProject ='PJ' . str_pad($number_P, 4, '0', STR_PAD_LEFT);
            $Projects->Project_name = $validated['project_name'];
            $Projects->Description = $validated['description'];
            $Projects->Status = 'Pending';
            $Projects->Deadline = $validated['deadline'];

            $Projects->save();
// end
            foreach ($validated['tasks'] as $taskData) {
                $Tasks = new Task();
                $lastNumber_T = Task::selectRaw("MAX(CAST(SUBSTR(idTask, 3) AS INTEGER)) as max_number")->value('max_number');
                $number_T = ($lastNumber_T ?? 0) + 1;
                $Tasks->idTask ='TK' . str_pad($number_T, 4, '0', STR_PAD_LEFT);
                $Tasks->idProject = $Projects->idProject;
                $Tasks->NameTask = $taskData['task_name'];
                $Tasks->Status = 'Pending';
                $Tasks->Description = $taskData['description'];
                $Tasks->weight = $taskData['weight'];

                $Tasks->save();
            }

            DB::commit();
            return redirect()->route('TLDashboard')->with('success', 'Create Project Success');

        } catch (\Throwable $e) {

            DB::rollBack();
            return redirect()->back()->withInput()->with('error','Something Error: ' . $e->getMessage());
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
        $query->whereDate('date', today()); })->count();
        $member_late_count = Member::where('Team_idTeam', $team_id)->whereHas('Employee.attendances', function ($query) {
        $query->whereDate('date', today())->whereTime('check_in', '>', '09:00:00'); })->count();


        $members_today = [];
        foreach ($members as $member) {
            $employee_id = $member->employee->idEmployee;
            $attendance = Attendance::where('idEmployee', $employee_id)->whereDate('date', today())->first();
            if ($attendance != null) {
                $members_today[] = $member;
            }
        }
        return view('TeamLeader.TLDashboard', compact('members', 'members_today', 'member_all_count', 'member_today_count', 'member_late_count'));
    }

}