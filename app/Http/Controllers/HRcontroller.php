<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Typeleave;
use App\Models\Role;
use App\Models\Team;
use App\Models\Department;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class HRcontroller extends Controller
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
        if ($request->filled('status')) {
            $query->where('Status', $request->status);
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



//----------------------------------------- Update ------------------------------------------------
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


// --------------------------------------- Store ---------------------------------------------------
    public function Emp_store(Request $request){
        try {
            $validated = $request->validate([
                'employee_Fname' => 'required|string|max:45',
                'employee_Lname' => 'required|string|max:45',
                'phone' => 'required|string|max:15',
                'email' => 'required|email|unique:Employee,email',
                'password' => 'required|min:4',
                'gender' => 'required|string',
                'address' => 'required|string',
                'manager' => 'required|string',
                'primary_department' => 'required|string',
                'idRole' => 'required|string',
                'idTeam' => 'required|string',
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
            $employee->manager_id = $validated['manager'];

            $employee->password_hash = Hash::make($validated['password']);
            $employee->Primary_Department_id = $validated['primary_department'];
            $employee->address = $validated['address'];
            $employee->idRole = $validated['idRole'];
            $employee->save();

            // Member::create([
            //     'idMember'            => 'MEM' . str_pad($number, 3, '0', STR_PAD_LEFT),
            //     'Employee_idEmployee' => $employee->idEmployee,
            //     'Team_idTeam'         => $validated['idTeam'],
            //     'Joined_at'           => now()->toDateString(),
            //     'Is_primary'          => 1,
            // ]);

            DB::commit();

            return redirect()->route('HrDashboard')->with('success', 'เพิ่มพนักงานเรียบร้อยแล้ว');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('addEmp store() failed: ' . $e->getMessage(), ['exception' => $e,]);

            return redirect()->back()->withInput()->with('error', 'เกิดข้อผิดพลาด กรุณาตรวจสอบข้อมูลอีกครั้ง - ' . $e->getMessage());
        }
    }
}