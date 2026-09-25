<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Taskassignment;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveRequest;
class AttendanceEmpController extends Controller
{
    public function index() {
        $Attendance = Attendance::where('idEmployee', Auth::user()->idEmployee)->get();
        $status = "";
        $TaskAssigned = Taskassignment::with('task')->where('Employee_idEmployee', Auth::user()->idEmployee)->get();
        $LeaveRequests = LeaveRequest::where('idEmployee', Auth::user()->idEmployee)->get();
        return view('Emp.EmpAttendance', compact('Attendance', 'status', 'TaskAssigned', 'LeaveRequests'));
    }
}
