<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Member;
use App\Models\Role;
use App\Models\Team;
use App\Models\LeaveDocument;
use App\Models\Typeleave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
class HRcontroller
{

    public function addEmp()
    {
        $managers = Employee::where('idRole', 'R002')->get();
        $roles = Role::all();
        $departments = Department::all();
        $teams = Team::all();

        return view('HR.addEmp', compact('managers', 'roles', 'departments', 'teams'));
    }

    public function dashboard()
    {
        return view('HR.HrDashboard');
    }


    public function editdashboard(Request $request)
    {
        $query = Employee::leftJoin(
            'Employee as manager',
            'Employee.manager_id',
            '=',
            'manager.idEmployee'
        )
            ->select(
                'Employee.*',
                'manager.Employee_Fname as manager_Fname',
                'manager.Employee_Lname as manager_Lname'
            );

        if ($request->filled('idRole')) {
            $query->where('Employee.idRole', $request->idRole);
        }

        if ($request->filled('Primary_Department_id')) {
            $query->where(
                'Employee.Primary_Department_id',
                $request->Primary_Department_id
            );
        }

        $emps = $query->get();

        return view('HR.HrEditDashboard', compact('emps'));
    }


    public function edit($idEmployee)
    {
        $emp = Employee::findOrFail($idEmployee);
        $managers = Employee::whereIn('idRole', ['R001', 'R002', 'R003', 'R004'])->where('idEmployee', '!=', $emp->idEmployee)->get();
        $roles = Role::whereIn('idRole', ['R001', 'R002', 'R003', 'R004'])->get();

        return view('HR.HrEdit', compact('emp', 'managers', 'roles'));
    }

    public function management(Request $request){
        
        
        $query = LeaveRequest::with(['employee', 'typeLeave']);
        if ($request->filled('Status')) {
            $query->where('Status', $request->Status);
        }

        if ($request->filled('type_Leave_idtype_Leave')) {
            $query->where('type_Leave_idtype_Leave', $request->type_Leave_idtype_Leave);
        }

        $leaveRequests = $query->orderBy('start_date', 'desc')->get();
        $leaveType = Typeleave::orderBy('idtype_Leave', 'ASC')->get();
        $LEQ_count = LeaveRequest::whereNotIn('Status', ['Approved', 'Rejected'])->count();
        $LEQ_approved = LeaveRequest::where('Status', 'Approved')->count();
        $LEQ_reject = LeaveRequest::where('Status', 'Rejected')->count();

        return view('HR.HrManagement', compact('leaveRequests', 'leaveType', 'LEQ_count', 'LEQ_approved', 'LEQ_reject' ));
    }

    public function leaveFile(LeaveDocument $leaveDocument)
    {
        $leaveRequest = LeaveRequest::where('idLeaveRequest', $leaveDocument->LeaveRequest_idLeaveRequest)->firstOrFail();
        $owner = Employee::where('idEmployee', $leaveRequest->idEmployee)->firstOrFail();

        if ($owner->idRole !== 'R003') {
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

        return back()->with('success', "Leave Request have been approved");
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
        return back()->with('success', "Leave quest have been rejected");
    }

    public function update(Request $request, $Employee)
    {

        $user = Auth::user();
        $emp = Employee::findOrFail($Employee);
        $request->validate([
            'employee_Fname' => 'required|string|max:45',
            'employee_Lname' => 'required|string|max:45',
            'phone' => 'required|string|max:13',
            'email' => 'required|email',
            'gender' => 'nullable|string|max:10',
            'address' => 'nullable|string',
            'card_id' => 'nullable|string',
            'edit_by' => 'nullable|string',

        ]);

        $emp->Employee_Fname = $request->employee_Fname;
        $emp->Employee_Lname = $request->employee_Lname;
        $emp->phone = $request->phone;
        $emp->email = $request->email;
        $emp->gender = $request->gender;
        $emp->address = $request->address;
        $emp->card_id = $request->card_id;
        $emp->edit_by = $user->idEmployee;

        $emp->save();

        return redirect()->route('HrEditDashboard')->with('success', 'successfully');
    }

    public function HrDelete($Employee){
    $emp = Employee::where('idEmployee', $Employee)->firstOrFail();
    if ($emp->idEmployee === Auth::user()->idEmployee)
        return back()->with('error', 'You cannot delete your own account.');

    $emp->forceDelete();

    return redirect()->route('HrDashboard')->with('success', 'Employee deleted successfully.');
    }

    public function Emp_store(Request $request)
    {
        try {
            $validated = $request->validate([
                'employee_Fname' => 'required|string|max:45',
                'employee_Lname' => 'required|string|max:45',
                'phone' => 'required|string|max:15',
                'email' => 'required|email|unique:Employee,email',
                'password' => 'required|min:8|confirmed',
                'gender' => 'required|string',
                'address' => 'required|string',
                'manager_id' => 'required|string',
                'Primary_Department_id' => 'required|string',
                'idRole' => 'required|string',
                'card_id' => 'required|string',
            ]);

            DB::beginTransaction();
            $employee = new Employee();

            $lastNumber = Employee::selectRaw("MAX(CAST(SUBSTR(idEmployee, 4) AS INTEGER)) as max_number")->value('max_number');
            $number = ($lastNumber ?? 0) + 1;
            $employee->idEmployee = 'EMP' . str_pad($number, 3, '0', STR_PAD_LEFT);

            $employee->Employee_Fname = $validated['employee_Fname'];
            $employee->Employee_Lname = $validated['employee_Lname'];
            $employee->phone = $validated['phone'];
            $employee->email = $validated['email'];
            $employee->gender = $validated['gender'];
            $employee->manager_id = $validated['manager_id'];
            $employee->password_hash = Hash::make($validated['password']);
            $employee->Primary_Department_id = $validated['Primary_Department_id'];
            $employee->address = $validated['address'];
            $employee->idRole = $validated['idRole'];
            $employee->card_id = $validated['card_id'];
            $employee->save();

            DB::commit();
            return redirect()
                ->route('HrDashboard')
                ->with('success', 'success');

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()
                ->back()->withInput()->with('error', 'Something Error' . $e->getMessage());
        }
    }

    public function hrDashboard(Request $request)
    {

        $dateFilter = $request->query('date_filter', 'today');

        if ($dateFilter === 'yesterday') {
            $today = Carbon::yesterday();
        } elseif ($dateFilter === 'this_week') {
            $today = Carbon::now()->startOfWeek();
        } elseif ($dateFilter === 'this_month') {
            $today = Carbon::now()->startOfMonth();
        } elseif ($dateFilter === 'this_year') {
            $today = Carbon::now()->startOfYear();
        } else {
            $today = Carbon::today();
        }

        $lateCutoff = '09:00:00';
        $leaveApprovedStatus = 'Approved';


        $todayAttendance = Attendance::whereDate('Date', $today)->get()->keyBy('idEmployee');
        $todayLeave = LeaveRequest::where('Status', $leaveApprovedStatus)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->get()
            ->keyBy('idEmployee');


        $allEmployees = Employee::with('department')->get();

        $onTimeToday = 0;
        $totalLate = 0;
        $onLeaveOrAbsent = 0;

        $allRows = [];

        foreach ($allEmployees as $employee) {
            $attendance = $todayAttendance->get($employee->idEmployee);
            $onLeave = $todayLeave->has($employee->idEmployee);

                if ($onLeave) {
                    $Status = 'Leave';
                    $StatusClass = 'Status-leave';
                    $onLeaveOrAbsent++;

                } elseif (!$attendance || empty($attendance->check_in)) {
                    $Status = 'Absent';
                    $StatusClass = 'Status-leave';
                    $onLeaveOrAbsent++;

                } else {
                    $checkIn = Carbon::parse($attendance->check_in)->format('H:i:s');

                if ($checkIn >= '06:00:00' && $checkIn <= '09:00:00') {
                    $Status = 'On-time';
                    $StatusClass = 'Status-ontime';
                    $onTimeToday++;
                } else {
                    $Status = 'Late';
                    $StatusClass = 'Status-late';
                    $totalLate++;
                }
            }

            $fullName = trim($employee->Employee_Fname . ' ' . $employee->Employee_Lname);

            $clockIn = '-';
            if ($attendance && $attendance->check_in) {
                $clockIn = Carbon::parse($attendance->check_in)->format('h:i A');
            }

            $clockOut = '-';
            if ($attendance && $attendance->check_out) {
                $clockOut = Carbon::parse($attendance->check_out)->format('h:i A');
            }

            $allRows[] = [
                'initials' => $this->initials($fullName),
                'name' => $fullName,
                'emp_id' => $employee->idEmployee,
                'department_id' => $employee->Primary_Department_id,
                'department' => $employee->department->DepartmentName ?? null,
                'date' => $today->format('M d, Y'),
                'clock_in' => $clockIn,
                'clock_out' => $clockOut,
                'Status' => $Status,
                'Status_class' => $StatusClass,
            ];
        }

        $search = $request->query('search');
        $departmentFilter = $request->query('department');
        $StatusFilter = $request->query('Status');

        $filteredRows = [];

        foreach ($allRows as $row) {
            if (
                $search && !str_contains(strtolower($row['name']), strtolower($search))
                && !str_contains(strtolower($row['emp_id']), strtolower($search))
            ) {
                continue;
            }

            if ($departmentFilter && $row['department_id'] !== $departmentFilter) {
                continue;
            }

            if ($StatusFilter && $row['Status'] !== $StatusFilter) {
                continue;
            }

            $filteredRows[] = $row;
        }

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pageItems = array_slice($filteredRows, ($currentPage - 1) * $perPage, $perPage);

        $employeesPage = new LengthAwarePaginator(
            $pageItems,
            count($filteredRows),
            $perPage,
            $currentPage,
            ['path' => $request->url()]
        );


        $employeesPage->appends($request->query());

        return view('HR.HrDashboard', [
            'attendances' => $pageItems,
            'employeesPage' => $employeesPage,
            'departments' => Department::orderBy('DepartmentName')->get(),
            'totalEmployee' => number_format($allEmployees->count()),
            'onTimeToday' => number_format($onTimeToday),
            'totalLate' => number_format($totalLate),
            'leave' => number_format($onLeaveOrAbsent),
        ]);
    }

    private function initials(?string $name): string
    {
        if (!$name) {
            return '?';
        }

        $parts = explode(' ', trim($name));

        return strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? '', 0, 1));
    }

    public function employeeLeaveHistory(Request $request)
    {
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
            );

        if ($request->filled('department')) {
            $query->where('Employee.Primary_Department_id', $request->department);
        }

        if ($request->filled('Status')) {
            $query->where('LeaveRequest.Status', $request->Status);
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

        return view('HR.HrEmployeeLeaveHistory', compact('attendances'));
    }
    public function profileOverviewEmployee($id)
    {
        $employee = Employee::with(['department', 'role'])->findOrFail($id);
        $fullname = trim($employee->Employee_Fname . ' ' . $employee->Employee_Lname);
        $initials = $this->initials($fullname);
        return view('HR.HrProfileOverviewEmployee', compact('employee', 'initials'));
    }


    public function hrAttendance()
    {
        return $this->showAttendance('HR.HrTimeAttendanceSystem');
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
            'lateCount'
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
}
