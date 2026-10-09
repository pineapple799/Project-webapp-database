<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Typeleave;
use App\Models\Taskassignment;
use App\Models\Employee;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Task;
use App\Models\LeaveDocument;

class EMPcontroller
{

    public function dashboard()
    {
        return view('Emp.EmpDashboard');
    }

    public function attendance()
    {
        $employee = Auth::user();
        
        $Attendance = Attendance::where(
            'idEmployee',
            $employee->idEmployee
        )->get();

        $Status = '';

        if (!$employee instanceof Employee) {
            abort(403);
        }

        $TaskAssigned = $employee
            ->taskAssignments()
            ->with('task')
            ->get();
        $LeaveRequests = LeaveRequest::where(
            'idEmployee',
            $employee->idEmployee
        )->get();
        
        return view('Emp.EmpAttendance', compact('Attendance', 'TaskAssigned', 'LeaveRequests'));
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

        // Attendance ย้อนหลัง
        $recentAttendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->orderBy('Date', 'desc')
            ->limit(4)
            ->get();

        // Attendance สัปดาห์นี้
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

                // ทำงานเกิน 8 ชั่วโมง = Overtime
                if ($minutes > 480) {
                    $overtimeMinutes += $minutes - 480;
                }
            }

            // เข้างานหลัง 09:00 = Late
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
            'lateCount'
        ));
    }

    public function clockIn(Request $request)
    {
        $employeeId = Auth::user()->idEmployee;

        $today = Carbon::today();

        // เช็กว่าเข้างานวันนี้ไปแล้วหรือยัง
        $existing = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereDate('Date', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already clocked in.');
        }

        // หา ID ล่าสุด เช่น AD0072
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

        // สร้าง ID เช่น AD0073
        $newAttendanceId = 'AD' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        DB::table('Attendance')->insert([
            'idAttendance' => $newAttendanceId,
            'idEmployee' => $employeeId,
            'Date' => $today,
            'check_in' => Carbon::now()->format('H:i:s'),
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
                'LeaveRequest.Status',
            );
        if ($request->filled('department')) {
            $query->where(
                'Employee.Primary_Department_id',
                '=',
                $request->department
            );
        }
        if ($request->filled('Status')) {
            $query->where(
                'LeaveRequest.Status',
                '=',
                $request->Status
            );
        }
        if ($request->filled('start_date')) {
            $query->whereDate(
                'LeaveRequest.start_date',
                '>=',
                $request->start_date
            );
        }
        if ($request->filled('end_date')) {
            $query->whereDate(
                'LeaveRequest.start_date',
                '<=',
                $request->end_date
            );
        }
        $attendances = $query
            ->orderBy('LeaveRequest.start_date', 'desc')
            ->paginate(10)
            ->withQueryString();
        return view('Emp.EmployeeEmployeeLeaveHistory', compact('attendances'));
    }

    public function tasks(Request $request)
    {
        $allTasks = TaskAssignment::with('task')
        ->whereHas('member', fn($q) => $q->where('Employee_idEmployee', Auth::id()))
        ->get();

        $pendingCount = $allTasks->where('task.Status', 'Pending')->count();
        $submittedCount = $allTasks->where('task.Status', 'Submitted')->count();
        $approvedCount = $allTasks->where('task.Status', 'Approved')->count();

        $Tasks = $request->filled('status')
        ? $allTasks->filter(fn($a) => $a->task?->Status === $request->status)
        : $allTasks;
        return view('Emp.EmpTasks', compact('Tasks', 'allTasks', 'pendingCount', 'submittedCount', 'approvedCount'));
    }
    public function leave()
    {
        $LeaveRequests = LeaveRequest::where('idEmployee', Auth::user()->idEmployee)->get();
        $leaveTypes = TypeLeave::all();
        return view('emp.EmpLeaveRequest', compact('LeaveRequests', 'leaveTypes'));
    }

    
    public function leaveStore(Request $request)
    {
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

            // Store the PDF privately
            $path = $file->store('leave-documents', 'local');

            LeaveDocument::create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'uploaded_at' => now(),
                'LeaveRequest_idLeaveRequest' => $leaveRequest->idLeaveRequest,
            ]);
        }

        return redirect()->route('LeaveSystem')
            ->with('success', 'Leave request submitted.');
    }




    public function taskShow($id)
    {
        $assignment = Taskassignment::with(
            'task.project'
        )
        ->where('Task_idTask', $id)
        ->first();
        
        if (!$assignment) {
            return "ไม่พบ TaskAssignment ของ Task ID: " . $id;
        }

        $task = $assignment->task;

        return view(
            'Emp.emp_task_detail',
            compact('task', 'assignment')
        );
        }
    }

