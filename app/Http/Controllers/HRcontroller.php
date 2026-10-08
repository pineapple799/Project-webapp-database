<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Member;
use App\Models\Role;
use App\Models\Team;
use App\Models\Typeleave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class HRcontroller
{

    public function addEmp(){
            $managers = Employee::whereIn('idRole', ['R001', 'R002', 'R003' , 'R004'])->get();
            $roles = Role::all() ;
            $departments = Department::all();
            $teams = Team::all();

            return view('HR.addEmp', compact('managers' , 'roles' , 'departments' ,'teams'));
        }

    public function dashboard(){
            return view('HR.HrDashboard');
        }

    public function editdashboard(){
            $emps = Employee::leftJoin('Employee as manager','Employee.manager_id','=','manager.idEmployee')
            ->select('Employee.*','manager.Employee_Fname as manager_Fname','manager.Employee_Lname as manager_Lname')->get();

            return view('HR.HrEditDashboard', compact('emps'));
        }

    public function edit($idEmployee){
            $emp = Employee::findOrFail($idEmployee) ;
            $managers = Employee::whereIn('idRole', ['R001', 'R002', 'R003' , 'R004'])->where('idEmployee', '!=', $emp->idEmployee)->get();
                $roles = Role::whereIn('idRole', ['R001', 'R002', 'R003', 'R004'])->get();

            return view('HR.HrEdit' , compact('emp' , 'managers' , 'roles'));
        }

    public function management(Request $request){
            $query = LeaveRequest::with('employee');
            if ($request->filled('Status')) {
                $query->where('Status', $request->Status);
            }
            if ($request->filled('type_Leave_idtype_Leave')) {
                $query->where('type_Leave_idtype_Leave', $request->type_Leave_idtype_Leave);
            }
            $leaveRequests = $query->orderBy('start_date', 'desc')->get();
            $leaveType = Typeleave::orderBy('type_Leave_idtype_Leave', 'ASC')->get();
            $LEQ_count = LeaveRequest::whereNotIn('Status', ['Approved', 'Rejected'])->count();
            $LEQ_approved = LeaveRequest::where('Status', 'Approved')->count();
            $LEQ_reject = LeaveRequest::where('Status', 'Rejected')->count();
            return view('HR.HrManagement', compact('leaveRequests', 'leaveType', 'LEQ_count', 'LEQ_approved', 'LEQ_reject'));
        }

    public function approved(LeaveRequest $leaveRequest){
            $user = Auth::user();
            $leaveRequest->update([
                'Status' => 'Approved',
                'hr_received_by' => $user->idEmployee,
            ]);
            return back()->with('success', "อนุมัติคำขอลาเรียบร้อยแล้ว");
        }

    public function reject(Request $request , LeaveRequest $leaveRequest){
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
            return back()->with('success', "ปฏิเสธคำขอลาเรียบร้อยแล้ว");
        }

    public function update(Request $request, $Employee){    
        
            $emp = Employee::findOrFail($Employee);
            $request -> validate([
                'employee_Fname' => 'required|string|max:45',
                'employee_Lname' => 'required|string|max:45',
                'phone' => 'required|string|max:13',
                'email' => 'required|email',
                'gender' => 'nullable|string|max:10',
                'address' => 'nullable|string',
            ]);
            
            $emp->Employee_Fname = $request->employee_Fname;
            $emp->Employee_Lname = $request->employee_Lname;
            $emp->phone = $request->phone;
            $emp->email = $request->email;
            $emp->gender = $request->gender;
            $emp->address = $request->address;
            $emp->save();

            return redirect()->route('HrEditDashboard')->with('success', 'successfully');
        }

    public function Emp_store(Request $request)
        {
            try {
                $validated = $request->validate([
                    'employee_Fname' => 'required|string|max:45',
                    'employee_Lname' => 'required|string|max:45',
                    'phone' => 'required|string|max:15',
                    'email' => 'required|email|unique:Employee,email',
                    'password' => 'required|min:4',
                    'gender' => 'required|string',
                    'address' => 'required|string',
                    'manager_id' => 'required|string',
                    'Primary_Department_id' => 'required|string',
                    'idRole' => 'required|string',
                    'idTeam' => 'required|string',
                ]);

                DB::beginTransaction();
                $employee = new Employee();

                $lastNumber = Employee::selectRaw("MAX(CAST(SUBSTR(idEmployee, 4) AS INTEGER)) as max_number")->value('max_number');
                $number = ($lastNumber ?? 0) + 1;
                $employee->idEmployee ='EMP' . str_pad($number, 3, '0', STR_PAD_LEFT);

                $employee->Employee_Fname = $validated['employee_Fname'];
                $employee->Employee_Lname = $validated['employee_Lname'];
                $employee->phone = $validated['phone'];
                $employee->email = $validated['email'];
                $employee->gender = $validated['gender'];
                $employee->manager_id = $validated['manager_id'];
                $employee->password_hash =Hash::make($validated['password']);
                $employee->Primary_Department_id =$validated['Primary_Department_id'];
                $employee->address = $validated['address'];
                $employee->idRole = $validated['idRole'];
                $employee->save();

                Member::create([
                    'idMember' => 'MB' . str_pad($number, 4, '0', STR_PAD_LEFT),
                    'Employee_idEmployee' => $employee->idEmployee,
                    'Team_idTeam' => $validated['idTeam'],
                    'Joined_at' => now()->toDateString(),
                    'Is_primary' => 1,
                ]);

                DB::commit();
                return redirect()
                    ->route('HrDashboard')
                    ->with('success', 'success');
            
                    } catch (\Throwable $e) {
                DB::rollBack();
                return redirect()
                    ->back()->withInput()->with('error','Something Error' . $e->getMessage());
            }
        }

    public function hrDashboard(Request $request)
        {
            // Work out which single date to check attendance/leave Status for,
            // based on the dropdown selection (defaults to today).
            $dateFilter = $request->query('date_filter', 'today');

            if ($dateFilter === 'yesterday') {
                $today = Carbon::yesterday();
            } elseif ($dateFilter === 'this_week') {
                $today = Carbon::now()->startOfWeek(); // Monday of this week
            } elseif ($dateFilter === 'this_month') {
                $today = Carbon::now()->startOfMonth(); // 1st of this month
            } elseif ($dateFilter === 'this_year') {
                $today = Carbon::now()->startOfYear(); // Jan 1st of this year
            } else {
                $today = Carbon::today();
            }

            $lateCutoff = '09:00:00'; // after this time = "Late"
            $leaveApprovedStatus = 'Approved'; // must match your LeaveRequest.Status value

            // Get today's attendance and leave records, keyed by employee ID
            $todayAttendance = Attendance::whereDate('Date', $today)->get()->keyBy('idEmployee');
            $todayLeave = LeaveRequest::where('Status', $leaveApprovedStatus)
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->get()
                ->keyBy('idEmployee');

            // --------------------------------------------------
            // STEP 1: Work out EVERY employee's Status today (needed for both
            // the stat cards AND the Status filter dropdown)
            // --------------------------------------------------
            $allEmployees = Employee::with('department')->get();

            $onTimeToday = 0;
            $totalLate = 0;
            $onLeaveOrAbsent = 0;

            $allRows = []; // every employee, turned into a display-ready row

            foreach ($allEmployees as $employee) {
                $attendance = $todayAttendance->get($employee->idEmployee);
                $onLeave = $todayLeave->has($employee->idEmployee);

                if ($onLeave) {
                    $Status = 'Leave';
                    $StatusClass = 'Status-leave';
                    $onLeaveOrAbsent++;
                } elseif ($attendance && $attendance->check_in > $lateCutoff) {
                    $Status = 'Late';
                    $StatusClass = 'Status-late';
                    $totalLate++;
                } elseif ($attendance) {
                    $Status = 'On-time';
                    $StatusClass = 'Status-ontime';
                    $onTimeToday++;
                } else {
                    $Status = 'Absent';
                    $StatusClass = 'Status-leave';
                    $onLeaveOrAbsent++;
                }

                $fullName = trim($employee->Employee_Fname.' '.$employee->Employee_Lname);

                $clockIn = '-';
                if ($attendance && $attendance->check_in) {
                    $clockIn = Carbon::parse($attendance->check_in)->format('h:i A');
                }

                $clockOut = '-';
                if ($attendance && $attendance->check_out) {
                    $clockOut = Carbon::parse($attendance->check_out)->format('h:i A');
                }

                $allRows[] = [
                    'avatar' => '',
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

            // --------------------------------------------------
            // STEP 2: Apply filters from the request (search box, department, Status)
            // --------------------------------------------------
            $search = $request->query('search');
            $departmentFilter = $request->query('department');
            $StatusFilter = $request->query('Status');

            $filteredRows = [];

            foreach ($allRows as $row) {
                if ($search && ! str_contains(strtolower($row['name']), strtolower($search))
                    && ! str_contains(strtolower($row['emp_id']), strtolower($search))) {
                    continue; // skip this row, doesn't match the search text
                }

                if ($departmentFilter && $row['department_id'] !== $departmentFilter) {
                    continue;
                }

                if ($StatusFilter && $row['Status'] !== $StatusFilter) {
                    continue;
                }

                $filteredRows[] = $row;
            }

            // --------------------------------------------------
            // STEP 3: Paginate the FILTERED results manually (10 per page)
            // --------------------------------------------------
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

            // Keep the filters in the pagination links (?page=2&search=...) when you click Next/2/3 etc.
            $employeesPage->appends($request->query());

            return view('HR.HrDashboard', [
                'attendances' => $pageItems, // just this page's rows for the table
                'employeesPage' => $employeesPage, // paginator object, for the buttons
                'departments' => Department::orderBy('DepartmentName')->get(),
                'totalEmployee' => number_format($allEmployees->count()),
                'onTimeToday' => number_format($onTimeToday),
                'totalLate' => number_format($totalLate),
                'leave' => number_format($onLeaveOrAbsent),
            ]);
        }

    private function initials(?string $name): string
        {
            if (! $name) {
                return '?';
            }

            $parts = explode(' ', trim($name));

            return strtoupper(substr($parts[0], 0, 1).substr($parts[1] ?? '', 0, 1));
        }

    public function employeeLeaveHistory(Request $request) {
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
                    'Role.Role_name' ,
                    'type_Leave.Type_Leave_Name',
                    'LeaveRequest.start_date',
                    'LeaveRequest.end_date',
                    'LeaveRequest.Status',      
                    );
                if($request->filled('department')) {
                    $query->where(
                        'Employee.Primary_Department_id', 
                        '=',
                        $request->department
                    );
                }
                if($request->filled('Status')) {
                    $query->where(
                        'LeaveRequest.Status',
                        '=',
                        $request->Status
                    );
                }
                if($request->filled('start_date')) {
                    $query->whereDate('LeaveRequest.start_date',
                        '>=',
                        $request->start_date
                    );
                }
                if($request->filled('end_date')) {
                    $query->whereDate('LeaveRequest.start_date',
                        '<=',
                        $request->end_date
                    );
                }
            $attendances = $query
                ->orderBy('LeaveRequest.start_date', 'desc')
                ->paginate(10)
                ->withQueryString();
            return view('HrEmployeeLeaveHistory', compact('attendances'));
        }

    public function profileOverviewEmployee($id)
        {
            $employee = Employee::with(['department', 'role'])->findOrFail($id);
            $fullname = trim($employee->Employee_Fname.' '.$employee->Employee_Lname);
            $initials = $this->initials($fullname);
            $avatar = '';
            return view('HR.HrProfileOverviewEmployee', compact('employee', 'initials', 'avatar'));
        }

    private function profileInitials(?string $name): string
        {
            if (! $name) {
                return '?';
            }

            $parts = explode(' ', trim($name));

            return strtoupper(substr($parts[0], 0, 1).substr($parts[1] ?? '', 0, 1));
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
}
