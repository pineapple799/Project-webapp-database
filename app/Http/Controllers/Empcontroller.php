<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Typeleave;
use App\Models\Taskassignment;
use App\Models\Employee;
use App\Models\TaskSubmittion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Task;
use App\Models\LeaveDocument;

class EMPcontroller
{

    public function dashboard()
    {
        $user = Auth::user();
        return view('Emp.EmpDashboard', compact('user'));
    }

    
    public function attendance()
    {
        $employee = Auth::user();

        if (!$employee instanceof Employee) {
            abort(403);
        }

        $Attendance = Attendance::where(
            'idEmployee',
            $employee->idEmployee
        )->get();

        $LeaveRequests = LeaveRequest::where(
            'idEmployee',
            $employee->idEmployee
        )->get();

        foreach ($Attendance as $atten) {

            $date = \Carbon\Carbon::parse($atten->Date)->toDateString();

            $onLeave = $LeaveRequests->contains(function ($leave) use ($date) {
                return $leave->status === 'Approved'
                    && $date >= $leave->start_date
                    && $date <= $leave->end_date;
            });

            if ($onLeave) {
                $atten->display_status = 'Leave';

            } elseif (empty($atten->check_in)) {
                $atten->display_status = 'Absent';

            } else {
                $checkIn = \Carbon\Carbon::parse($atten->check_in)->format('H:i:s');

                if ($checkIn >= '06:00:00' && $checkIn <= '09:00:00') {
                    $atten->display_status = 'On Time';
                } else {
                    $atten->display_status = 'Late';
                }
            }
        }

        $TaskAssigned = $employee
            ->taskAssignments()
            ->with('task')
            ->get();

        return view('Emp.EmpAttendance',compact('Attendance', 'TaskAssigned', 'LeaveRequests', 'employee'));
    }


    public function employeeAttendance(Request $request)
    {
        return $this->showAttendance('Emp.EmployeeTimeAttendanceSystem');
    }

    public function teamLeaderAttendance()
    {

        return $this->showAttendance('TeamLeaderTimeAttendanceSystem');
    }

    private function showAttendance($view)
    {
        $employeeId = Auth::user()->idEmployee;

        $today = Carbon::today();

        $todayAttendance = DB::table('Attendance')->where('idEmployee', $employeeId)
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

                $checkIn = Carbon::parse($attendance->check_in)->format('H:i:s');

                if ($checkIn < '06:00:00' || $checkIn > '09:00:00') {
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


        $newAttendanceId = 'AD' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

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


    public function employeeLeaveHistory(Request $request)
    {
        $user = Auth::user();

        $query = DB::table('LeaveRequest')
            ->join('Employee', 'LeaveRequest.idEmployee', '=', 'Employee.idEmployee')
            ->join('Role', 'Employee.idRole', '=', 'Role.idRole')
            ->join('type_Leave', 'LeaveRequest.type_Leave_idtype_Leave', '=', 'type_Leave.idtype_Leave')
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

        return view('Emp.EmployeeEmployeeLeaveHistory', compact('attendances'));
    }
    public function tasks(Request $request)
        {
        $user = Auth::user();

        $allTasks = TaskAssignment::with('task')
            ->whereHas('member', fn($q) => $q->where('Employee_idEmployee', $user->idEmployee))
            ->get()
            ->filter(fn($a) => $a->task !== null)
            ->values();


        $taskIds = $allTasks->map(fn($a) => $a->task->getKey())
            ->unique()
            ->values();

        $submissions = TaskSubmittion::where('user_id', $user->id)
            ->whereIn('task_id', $taskIds)
            ->get()
            ->keyBy('task_id');

        $allTasks->each(function ($assignment) use ($submissions) {
            $submission = $submissions->get($assignment->task->getKey());

            $assignment->submissionStatus = strtolower(
                trim((string) ($submission?->status ?? 'in progress'))
            );
        });

        $InProgressCount = $allTasks->filter(
            fn($a) => $a->submissionStatus === 'in progress'
        )->count();

        $submittedCount = $allTasks->filter(
            fn($a) => $a->submissionStatus === 'submitted'
        )->count();

        $completeCount = $allTasks->filter(
            fn($a) => in_array($a->submissionStatus, ['complete', 'completed'], true)
        )->count();

        $rejectCount = $allTasks->filter(
            fn($a) => in_array($a->submissionStatus, ['reject', 'rejected'], true)
        )->count();


        $currentStatus = strtolower(trim($request->query('status', '')));


        $Tasks = $allTasks->filter(function ($assignment) use ($currentStatus) {
            $status = $assignment->submissionStatus;

            if ($currentStatus === '') {
                return true;
            }

            return match ($currentStatus) {
                'in progress' => $status === 'in progress',
                'submitted' => $status === 'submitted',
                'complete', 'completed' => in_array($status, ['complete', 'completed'], true),
                'reject', 'rejected' => in_array($status, ['reject', 'rejected'], true),
                default => true,
            };
        })->values();

        return view('Emp.EmpTasks', compact(
            'user',
            'Tasks',
            'allTasks',
            'currentStatus',
            'InProgressCount',
            'submittedCount',
            'completeCount',
            'rejectCount'
        ));

    }

    public function leave()
    {
        $user = Auth::user();
        $LeaveRequests = LeaveRequest::where('idEmployee', Auth::user()->idEmployee)->get();
        $leaveTypes = TypeLeave::all();
        return view('emp.EmpLeaveRequest', compact('LeaveRequests', 'leaveTypes', 'user'));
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
            'leave_document' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $leaveRequest = LeaveRequest::create([
            'idEmployee' => Auth::user()->idEmployee,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'Status' => 'Pending',
            'type_Leave_idtype_Leave' => $validated['type_Leave_idtype_Leave'],
        ]);

        if ($request->hasFile('leave_document')) {
            $file = $request->file('leave_document');
            $path = $file->store('leave-documents', 'local');

            LeaveDocument::create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'LeaveRequest_idLeaveRequest' => $leaveRequest->idLeaveRequest,
            ]);
        }

        return redirect()->route('LeaveSystem')
            ->with('success', 'Leave request submitted.');
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()
            ->with('error', $th->getMessage());
        }
        
    }




public function taskShow($id)
{
    $user = Auth::user();

    $assignment = TaskAssignment::where('idTask', $id)
        ->whereHas('member', function ($query) use ($user) {
            $query->where('Employee_idEmployee', $user->idEmployee);
        })
        ->firstOrFail();

    $task = Task::with('project')
        ->where('idTask', $assignment->idTask)
        ->firstOrFail();

    $submission = TaskSubmittion::where('task_id', $task->idTask)
        ->where('idEmployee', $user->idEmployee)
        ->first();

    $status = $task->Status;

    return view('Emp.emp_task_detail', compact(
        'user',
        'task',
        'submission',
        'status'
    ));
}


public function submitTask(Request $request, $id)
{
    $validated = $request->validate([
        'submission' => 'nullable|string|required_without_all:file,file_url',
        'file' => 'nullable|file|max:10240|required_without_all:submission,file_url',
        'file_url' => 'nullable|url|max:2048|required_without_all:submission,file',
    ], [
        'submission.required_without_all' => 'Please provide a submission description, upload a file, or enter a URL.',
        'file.required_without_all' => 'Please provide a submission description, upload a file, or enter a URL.',
        'file.file' => 'The selected file is invalid.',
        'file.max' => 'The file size must not exceed 10 MB.',
        'file_url.required_without_all' => 'Please provide a submission description, upload a file, or enter a URL.',
        'file_url.url' => 'Please enter a valid URL.',
        'file_url.max' => 'The URL must not exceed 2048 characters.',
    ]);

    $user = Auth::user();

    $assignment = TaskAssignment::with('task')
        ->where('idTask', $id)
        ->whereHas('member', function ($query) use ($user) {
            $query->where('Employee_idEmployee', $user->idEmployee);
        })
        ->firstOrFail();

    $task = $assignment->task;

    $taskId = $task->idTask;
    $taskCheck = Task::where('idTask', $taskId)->firstOrFail();

    $existing = TaskSubmittion::where('task_id', $taskId)
        ->where('idEmployee', $user->idEmployee)
        ->first();

    $filePath = $existing?->file_path;

    if ($request->hasFile('file')) {
        if ($filePath) {
            Storage::disk('public')->delete($filePath);
        }

        $filePath = $request->file('file')
            ->store('task_submissions', 'public');
    }

    TaskSubmittion::updateOrCreate(
        [
            'task_id' => $taskId,
            'idEmployee' => $user->idEmployee,
        ],
        [
            'Description' => $validated['submission'] ?? null,
            'file_path' => $filePath,
            'URL' => $validated['file_url'] ?? null,
            'status' => 'Submitted',
            'submitted_at' => now()->toDateString(),
        ]
    );

    Task::where('idTask', $taskId)
        ->update([
            'Status' => 'Submitted',
        ]);

    $statusAfterUpdate = Task::where('idTask', $taskId)
        ->value('Status');

    if ($statusAfterUpdate !== 'Submitted') {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Unable to update task status. Current status: ' . ($statusAfterUpdate ?? 'NULL'));
    }

    return redirect()
        ->route('EmpTask')
        ->with('success', 'Task Submitted Successfully.');
}


    public function deleteSubmission($id)
    {
        $submission = TaskSubmittion::where('task_id', $id)
            ->where('idEmployee', Auth::id())
            ->firstOrFail();

        $submission->delete();

        Task::where('idTask', $id)->update(['Status' => 'In Progress']);

        return redirect()->route('EmpTask')
            ->with('success', 'Submission deleted successfully.');
    }
}
