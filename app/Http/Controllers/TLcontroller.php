<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Member;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\Team;
use App\Models\LeaveRequest;
use App\Models\TypeLeave;
use App\Models\TaskSubmittion;
use App\Models\LeaveDocument;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TLcontroller
{

    //------------------------------------- GOGO ---------------------------------------
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $Teams = Team::where('Employee_idLeader', $user->idEmployee)->get();
        if ($Teams->isEmpty()) {
            abort(403, 'Not Found');
        }
        $Team = $request->Team;
        if (!$Team || !$Teams->contains('idTeam', $Team)) {
            $Team = $Teams->first()->idTeam;
        }
        $teamId = $Team;
        $members = Member::where('Team_idTeam', $teamId)->whereNull('Left_at')->with([
            'employee.attendances' => function ($query) {
                $query->whereDate('Date', today());
            }
        ])->get();

        $member_all_count = $members->count();
        $member_today_count = Member::where('Team_idTeam', $teamId)->whereNull('Left_at')->whereHas('employee.attendances', function ($query) {
            $query->whereDate('Date', today())->whereTime('check_in', '<=', '09:00:00');
        })->count();

        $member_late_count = Member::where('Team_idTeam', $teamId)->whereNull('Left_at')->whereHas('employee.attendances', function ($query) {
            $query->whereDate('Date', today())->whereTime('check_in', '>', '09:00:00');
        })->count();

        $members_today = $members->filter(fn($m) => $m->employee && $m->employee->attendances->isNotEmpty())->values();

        $status = $request->status;
        $Projects = Project::where('ProjectleaderByEmployee_idEmployee', $user->idEmployee)->with('tasks')->when($status && $status !== 'All', function ($query) use ($status) {
            $query->where('Status', $status);
        })->get();

        $totalTasks = 0;
        $completedTasks = 0;
        foreach ($Projects as $project) {
            $totalTasks += $project->tasks->count();
            $completedTasks += $project->tasks->where('Status', 'Completed')->count();
            $totalWeight = $project->tasks->sum('Weight');
            $completedWeight = $project->tasks->where('Status', 'Completed')->sum('Weight');
            $progress = $totalWeight > 0 ? round(($completedWeight / $totalWeight) * 100, 2) : 0;
            if ($progress == 100 && $project->Status !== 'Completed') {
                $project->update(['Status' => 'Completed']);
            }
        }
        $pendingTasks = $totalTasks - $completedTasks;

        return view('TeamLeader.TLDashboard', compact('members', 'members_today', 'member_all_count', 'member_today_count', 'member_late_count', 'pendingTasks', 'Projects', 'user', 'Teams', 'Team'));
    }

    public function myProject()
    {
        $user = Auth::user();
        $Projects = Project::where('ProjectleaderByEmployee_idEmployee', $user->idEmployee)->get();
        $In_progress_count = $Projects->where('Status', 'In Progress')->count();
        $Pending_count = $Projects->where('Status', 'Pending')->count();
        $Completed_count = $Projects->where('Status', 'Completed')->count();
        $Projects = $Projects->whereIn('Status', ['In Progress', 'Pending']);
        return view('TeamLeader.TLmyProject', compact('Projects', 'In_progress_count', 'Completed_count', 'Pending_count', 'user'));
    }

    public function addTask($idProject)
    {
        $user = Auth::user();
        $Tasks = Task::where('idProject', $idProject)->orderByDesc('Weight')->get();
        return view('TeamLeader.TLaddTask', compact('idProject', 'Tasks', 'user'));
    }

    public function assignTask()
    {
        $user = Auth::user();
        $Projects = Project::where('ProjectleaderByEmployee_idEmployee', $user->idEmployee)->whereIn('Status', ['In Progress', 'Pending'])->get();
        return view('TeamLeader.TLassignTask', compact('Projects', 'user'));
    }

    public function assignToEmp(Request $request, $idProject)
    {
        $user = Auth::user();
        $Tasks = Task::where('idProject', $idProject)->orderBy('Weight', 'DESC')->get();

        $Task = $request->Task;
        if (!$Task || !$Tasks->contains('idTask', $Task)) {
            $Task = $Tasks->first()?->idTask;
        }

        $Teams = Team::where('Employee_idLeader', $user->idEmployee)
            ->whereHas('projects', fn($q) => $q->where('Project.idProject', $idProject))
            ->get();

        $Team = $request->Team;
        if (!$Team || !$Teams->contains('idTeam', $Team)) {
            $Team = $Teams->first()?->idTeam;
        }

        $Members = $Team
            ? Member::where('Team_idTeam', $Team)
                ->whereNull('Left_at')
                ->with('employee', 'taskAssignments.task')
                ->get()
            : collect();

        foreach ($Members as $Member) {
            $Assignments = $Member->taskAssignments;
            $Member->task_count = $Assignments->count();
            $Member->workload = $Assignments->sum(fn($a) => $a->task?->Weight ?? 0);
        }

        return view('TeamLeader.TLassignToEmp', compact('Tasks', 'Members', 'Task', 'Teams', 'Team', 'user'));
    }

    public function management(Request $request)
    {
        $user = Auth::user();
        $member = Employee::where('manager_id', $user->idEmployee)->get();
        $leaveRequests = LeaveRequest::with('documents')->whereIn('idEmployee', $member->pluck('idEmployee'))->orderBy('start_date', 'desc')->get();
        $leaveType = Typeleave::orderBy('type_Leave_idtype_Leave', 'ASC')->get();
        $taskSubmissions = TaskSubmittion::whereIn('idEmployee', $member->pluck('idEmployee'))->get();
        $LEQ_count = LeaveRequest::whereIn('idEmployee', $member->pluck('idEmployee'))->whereNotIn('Status', ['Approved', 'Rejected'])->count();
        $LEQ_approved = LeaveRequest::whereIn('idEmployee', $member->pluck('idEmployee'))->where('Status', 'Approved')->count();
        $LEQ_reject = LeaveRequest::whereIn('idEmployee', $member->pluck('idEmployee'))->where('Status', 'Rejected')->count();
        return view('TeamLeader.TLapprovedLeave', compact('leaveRequests', 'leaveType', 'LEQ_count', 'LEQ_approved', 'LEQ_reject', 'user', 'taskSubmissions'));
    }


    public function TaskManagement(Request $request)
    {
        $user = Auth::user();
        $members = Employee::where('manager_id', $user->idEmployee)->pluck('idEmployee');

        $taskSubmissions = TaskSubmittion::whereIn('idEmployee', $members)->where('status', 'Submitted')->orderBy('submitted_at', 'DESC')->get();
        return view('TeamLeader.TLTaskApproved', compact('user', 'taskSubmissions'));
    }

    public function employeeLeaveHistory(Request $request)
    {
        $user = Auth::user();

        $query = DB::table('LeaveRequest')
            ->join('Employee', 'LeaveRequest.idEmployee', '=', 'Employee.idEmployee')
            ->join('Role', 'Employee.idRole', '=', 'Role.idRole')
            ->join('type_Leave', 'LeaveRequest.type_Leave_idtype_Leave', '=', 'type_Leave.idtype_Leave')
            ->join('Department', 'Employee.Primary_Department_id', '=', 'Department.idDepartment')
            ->select(
                'Employee.idEmployee',
                'Employee.Employee_Fname',
                'Employee.Employee_Lname',
                'Employee.idRole',
                'Role.Role_name',
                'type_Leave.Type_Leave_Name',
                'LeaveRequest.start_date',
                'LeaveRequest.end_date',
                'LeaveRequest.Status'
            )
            // กรองเฉพาะของตัวเอง
            ->where('LeaveRequest.idEmployee', '=', $user->idEmployee);

        if ($request->filled('status')) {
            $query->where('LeaveRequest.Status', '=', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('LeaveRequest.start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('LeaveRequest.start_date', '<=', $request->end_date);
        }

        $attendances = $query
            ->orderBy('LeaveRequest.start_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('TeamLeader.TLEmployeeLeaveHistory', compact('attendances'));
    }


    //------------------------------------- Delete ---------------------------------------
    public function deleteTask($idTask)
    {
        $user = Auth::user();

        $task = Task::where('idTask', $idTask)->whereHas('project', fn($q) =>
            $q->where('ProjectleaderByEmployee_idEmployee', $user->idEmployee))->firstOrFail();

        $task->taskAssignments()->delete();
        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }




    //------------------------------------- Store ---------------------------------------
    public function TL_store(Request $request)
    {
        $validated = $request->validate([
            'idProject' => 'required|exists:Project,idProject',
            'tasks' => 'required|array|min:1',
            'tasks.*.task_name' => 'required|string|max:255',
            'tasks.*.description' => 'required|string|max:500',
            'tasks.*.weight' => 'required|integer|min:0|max:100',
            'tasks.*.deadline' => 'required|date|after_or_equal:today',
        ], [
            'tasks.required' => 'Please add at least one task.',
            'tasks.min' => 'Please add at least one task.',
            'tasks.*.task_name.required' => 'Please enter a task name.',
            'tasks.*.description.required' => 'Please enter a task description.',
            'tasks.*.weight.required' => 'Please enter the task weight.',
            'tasks.*.deadline.required' => 'Please select a deadline.',
            'tasks.*.deadline.after_or_equal' => 'The deadline must be today or a future date.',
        ]);

        $existingWeight = Task::where('idProject', $validated['idProject'])->sum('Weight');
        $newWeight = collect($validated['tasks'])->sum('weight');
        $totalWeight = $existingWeight + $newWeight;

        if ($totalWeight > 100) {
            return back()->withInput()->withErrors([
                'tasks' => "Total task weight cannot exceed 100%. Current total: {$totalWeight}%.",
            ]);
        }

        try {
            DB::transaction(function () use ($validated) {
                foreach ($validated['tasks'] as $taskData) {
                    Task::create([
                        'idProject' => $validated['idProject'],
                        'NameTask' => $taskData['task_name'],
                        'Status' => 'Pending',
                        'Weight' => $taskData['weight'],
                        'Deadline' => $taskData['deadline'],
                        'Description' => $taskData['description'],
                    ]);
                }
            });

            return redirect()->route('TLmyProject')->with('success', 'Tasks created successfully.');

        } catch (\Throwable $e) {

            return back()->withInput()->with('error', $e->getMessage());
        }
    }


    public function assign_store(Request $request)
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:Task,idTask',
            'Team' => 'nullable|exists:Team,idTeam',
            'team_id' => 'nullable|exists:Team,idTeam',
            'employees' => 'required|array|min:1',
            'employees.*' => 'required|distinct|exists:Employee,idEmployee',

        ]);

        try {
            $user = Auth::user();
            DB::transaction(function () use ($validated, $user) {
                $task = Task::where('idTask', $validated['task_id'])->firstOrFail();
                $project = Project::where('idProject', $task->idProject)->where('ProjectleaderByEmployee_idEmployee', $user->idEmployee)->firstOrFail();

                $teamQuery = Team::where('Employee_idLeader', $user->idEmployee)->whereHas('projects', function ($query) use ($project) {
                    $query->where('Project.idProject', $project->idProject);
                });


                $selectedTeam = $validated['Team'] ?? $validated['team_id'] ?? null;

                if ($selectedTeam) {
                    $teamQuery->where('idTeam', $selectedTeam);
                }

                $team = $teamQuery->first();

                if (!$team) {
                    throw new \RuntimeException(
                        'No team is linked to this project.'
                    );
                }

                $employeeIds = collect($validated['employees'])->unique()->values();

                $members = Member::where('Team_idTeam', $team->idTeam)->whereNull('Left_at')->whereIn('Employee_idEmployee', $employeeIds)->get();

                if (
                    $members->pluck('Employee_idEmployee')
                        ->unique()
                        ->count() !== $employeeIds->count()
                ) {
                    throw new \RuntimeException(
                        'Some selected employees are not active members of this team. Please select the team members again.'
                    );
                }

                $memberIds = $members->pluck('idMember');
                TaskAssignment::where('idTask', $task->idTask)->whereNotIn('idMember', $memberIds)->delete();

                foreach ($memberIds as $memberId) {
                    TaskAssignment::firstOrCreate([
                        'idTask' => $task->idTask,
                        'idMember' => $memberId,
                        'AssignedByidEmployee' => $user->idEmployee,
                    ]);
                }

                $task->update(['Status' => 'In Progress',]);
            });

            return redirect()->route('TLassignTask')->with('success', 'AssignTask Success');

        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Something Error: ' . $e->getMessage());
        }
    }

    public function leaveFile(LeaveDocument $leaveDocument)
    {
        $user = Auth::user();
        $leaveRequest = LeaveRequest::where('idLeaveRequest', $leaveDocument->LeaveRequest_idLeaveRequest)->firstOrFail();
        $employeeIds = Employee::where('manager_id', $user->idEmployee)->pluck('idEmployee')->toArray();

        if (!in_array($leaveRequest->idEmployee, $employeeIds)) {
            abort(403);
        }

        if (!$leaveDocument->file_path || !Storage::disk('local')->exists($leaveDocument->file_path)) {
            abort(404, 'File not found');
        }

        return response()->file(Storage::disk('local')->path($leaveDocument->file_path));
    }

    public function approved(LeaveRequest $leaveRequest)
    {
        $user = Auth::user();
        $leaveRequest->update([
            'Status' => 'Approved',
            'hr_received_by' => $user->idEmployee,
        ]);
        return back()->with('success', "success");
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $request->validate([
            'reject_reason' => 'required|string|max:500',
        ]);

        $user = Auth::user();
        $leaveRequest->update([
            'Status' => 'Rejected',
            'hr_received_at' => now(),
            'hr_received_by' => $user->idEmployee,
            'reject_reason' => $request->reject_reason,
        ]);
        return back()->with('success', "success");
    }



    public function approvedTask($id)
    {
        $user = Auth::user();

        $employeeIds = Employee::where('manager_id', $user->idEmployee)->pluck('idEmployee');

        $submission = TaskSubmittion::whereKey($id)->whereIn('idEmployee', $employeeIds)->firstOrFail();

        $submission->update([
            'status' => 'Approved',
        ]);

        $this->updateStatusIfAllSubmissionsApproved(
            $submission->task_id
        );

        return back()->with('success','Task submission approved successfully.');
    }


    public function rejectTask(Request $request, $id)
    {
        $request->validate(
            ['reject_reason' => 'required|string|max:500',],
            [
                'reject_reason.required' => 'Please provide a reason for rejection.',
                'reject_reason.max' => 'The rejection reason must not exceed 500 characters.',
            ]
        );

        $user = Auth::user();
        $memberIds = Employee::where('manager_id', $user->idEmployee)->pluck('idEmployee');

        $submission = TaskSubmittion::whereKey($id)->whereIn('user_id', $memberIds)->firstOrFail();
        $submission->update(['status' => 'Reject', 'reject_reason' => $request->reject_reason,]);

        return back()->with('success', 'Task submission rejected successfully.');
    }






    public function updateStatusIfAllSubmissionsApproved($taskId): bool
    {
        // ค้นหา Task จากตาราง Task
        $task = Task::where('idTask', $taskId)->first();

        if (!$task) {
            return false;
        }

        // ดึงรายชื่อพนักงานทั้งหมดที่ได้รับมอบหมายงานนี้
        $assignedEmployeeIds = TaskAssignment::with('member')
            ->where('idTask', $task->idTask)
            ->get()
            ->map(function ($assignment) {
                return $assignment->member?->Employee_idEmployee;
            })
            ->filter()
            ->unique()
            ->values();

        // ถ้าไม่มีผู้ได้รับมอบหมาย ไม่เปลี่ยนสถานะ
        if ($assignedEmployeeIds->isEmpty()) {
            return false;
        }

        // ดึงรายชื่อพนักงานที่ได้รับอนุมัติแล้วจาก TaskSubmittion
        $approvedEmployeeIds = TaskSubmittion::where(
            'task_id',
            $task->idTask
        )
            ->whereIn('idEmployee', $assignedEmployeeIds)
            ->whereRaw('LOWER(TRIM(status)) = ?', ['approved'])
            ->pluck('idEmployee')
            ->unique();

        // เมื่อพนักงานทุกคนผ่านการอนุมัติ
        if (
            $approvedEmployeeIds->count()
            === $assignedEmployeeIds->count()
        ) {
            // เปลี่ยนสถานะส่วนกลางของงานในตาราง Task
            $task->update([
                'Status' => 'Completed',
            ]);

            return true;
        }

        return false;
    }




    public function index(Request $request)
    {
        return $this->showAttendance('EmployeeTimeAttendanceSystem');
    }

    public function teamLeaderAttendance()
    {
        return $this->showAttendance('TeamLeader.TeamLeaderTimeAttendanceSystem');
    }

    private function showAttendance($view)
    {
        $employeeId = Auth::user()->idEmployee;

        $today = Carbon::today();

        $todayAttendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereDate('Date', $today)
            ->first();

        $recentAttendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->orderBy('Date', 'desc')
            ->limit(4)
            ->get();

        $weekAttendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereBetween('Date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->get();

        $totalMinutes = 0;
        $overtimeMinutes = 0;
        $lateCount = 0;

        foreach ($weekAttendance as $attendance) {
            if ($attendance->check_in && $attendance->check_out) {
                $in = Carbon::parse($attendance->check_in);
                $out = Carbon::parse($attendance->check_out);

                $minutes = $in->diffInMinutes($out);

                $totalMinutes += $minutes;

                if ($minutes > 480) {
                    $overtimeMinutes += $minutes - 480;
                }
            }

            if ($attendance->check_in) {
                $checkIn = Carbon::parse($attendance->check_in);

                if ($checkIn->format('H:i') > '09:00') {
                    $lateCount++;
                }
            }
        }

        $totalHours = $this->formatMinutes($totalMinutes);

        $overtime = $this->formatMinutes($overtimeMinutes);

        return view($view, compact(
            'todayAttendance',
            'recentAttendance',
            'totalHours',
            'overtime',
            'lateCount',
            'employeeId'
        ));
    }

    public function clockIn(Request $request)
    {
        $employeeId = Auth::user()->idEmployee;
        $clockInTime = Carbon::now()->format('H:i:s');

        if ($clockInTime < '06:00:00' || $clockInTime > '09:00:00') {
            return back()->with('error', 'Clock-in is available from 06:00 to 09:00.');
        }

        $today = Carbon::today();

        $existing = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereDate('Date', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already clocked in.');
        }

        $lastAttendance = DB::table('Attendance')
            ->where('idAttendance', 'like', 'AD%')
            ->orderByDesc('idAttendance')
            ->first();

        if ($lastAttendance) {
            $lastNumber = (int) substr($lastAttendance->idAttendance, 2);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $newAttendanceId = 'AD' . str_pad(
            $newNumber,
            4,
            '0',
            STR_PAD_LEFT
        );

        DB::table('Attendance')->insert([
            'idAttendance' => $newAttendanceId,
            'idEmployee' => $employeeId,
            'Date' => $today,
            'check_in' => $clockInTime,
        ]);

        return back()->with('success', 'Clock in successful.');
    }

    public function clockOut(Request $request)
    {
        $employeeId = Auth::user()->idEmployee;

        $today = Carbon::today();

        $attendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereDate('Date', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Please clock in first.');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'You have already clocked out.');
        }

        DB::table('Attendance')
            ->where('idAttendance', $attendance->idAttendance)
            ->update([
                'check_out' => Carbon::now()->format('H:i:s'),
            ]);

        return back()->with('success', 'Clock out successful.');
    }

    private function formatMinutes($minutes)
    {
        $hours = floor($minutes / 60);

        $mins = $minutes % 60;

        return $hours . 'h ' . $mins . 'm';
    }



    public function leave()
    {
        $user = Auth::user();
        $LeaveRequests = LeaveRequest::with('documents')->where('idEmployee', Auth::user()->idEmployee)->get();
        $leaveTypes = TypeLeave::all();
        return view('TeamLeader.TLleave', compact('LeaveRequests', 'leaveTypes', 'user'));
    }

    public function leaveStore(Request $request)
    {
        try {
            //code...
            $validated = $request->validate([
                'type_Leave_idtype_Leave' => 'required|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'reason' => 'required|string|max:500',
                'leave_document' => 'nullable|file|mimes:pdf|max:20480',
            ]);

            $file = $request->file('leave_document');
            $path = $file?->store('leave-documents', 'local');
            try {
                DB::transaction(function () use ($validated, $file, $path): void {
                    $leaveRequest = LeaveRequest::create([
                        'idEmployee' => Auth::user()->idEmployee,
                        'start_date' => $validated['start_date'],
                        'end_date' => $validated['end_date'],
                        'reason' => $validated['reason'],
                        'Status' => 'Pending',
                        'type_Leave_idtype_Leave' => $validated['type_Leave_idtype_Leave'],
                    ]);
                    if ($file && $path) {
                        $leaveRequest->documents()->create([
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $path,
                        ]);
                    }
                });
            } catch (\Throwable $exception) {
                if ($path) {
                    Storage::disk('local')->delete($path);
                }
                throw $exception;
            }

            return redirect()->route('TLLeaveSystem')->with('success', 'Leave request submitted.');

        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    public function leaveDocument(string $id, string $documentId)
    {
        $document = LeaveDocument::where('idLeaveDocument', $documentId)
            ->where('LeaveRequest_idLeaveRequest', $id)
            ->whereHas('leaveRequest', fn ($query) => $query->where('idEmployee', Auth::user()->idEmployee))
            ->firstOrFail();
        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->file_path), 404);

        return $disk->response($document->file_path, basename($document->file_name), [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}

