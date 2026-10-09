<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeEmployeeLeaveHistoryController extends Controller
{
    public function index(Request $request)
    {
        // ดึงรหัสพนักงานจาก Session (ถ้าไม่มีจะได้ null)
        $idEmployee = session('idEmployee');

        // ถ้าไม่มี Session ให้กลับไปหน้า Login
        if (!$idEmployee) {
            return redirect()->route('login');
        }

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
            );

        // กรองตามรหัสพนักงานเมื่อมี Session
        if ($idEmployee) {
            $query->where('LeaveRequest.idEmployee', $idEmployee);
        } else {
            // ถ้าไม่มี Session ให้ไม่แสดงข้อมูล
            $query->whereRaw('1 = 0');
        }

        // กรองตามสถานะ
        if ($request->filled('status')) {
            $query->where(
                'LeaveRequest.Status',
                $request->status
            );
        }

        // กรองวันที่เริ่มต้น
        if ($request->filled('start_date')) {
            $query->whereDate(
                'LeaveRequest.start_date',
                '>=',
                $request->start_date
            );
        }

        // กรองวันที่สิ้นสุด
        if ($request->filled('end_date')) {
            $query->whereDate(
                'LeaveRequest.start_date',
                '<=',
                $request->end_date
            );
        }

        // เรียงวันที่ล่าสุดก่อน และแบ่งหน้า
        $attendances = $query
            ->orderBy('LeaveRequest.start_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view(
            'EmployeeEmployeeLeaveHistory',
            compact('attendances')
        );
    }
}