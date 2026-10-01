<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\Typeleave;
class LeaveSystemController extends Controller
{
    public function index() {
        $LeaveRequests = LeaveRequest::where('idEmployee', Auth::user()->idEmployee)->get();
        $leaveTypes = TypeLeave::all();
        return view('emp.EmpLeaveRequest', compact('LeaveRequests', 'leaveTypes'));
    }
    
    // LeaveSystemController.php
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_Leave_idtype_Leave' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        LeaveRequest::create([
            'idEmployee' => Auth::user()->idEmployee,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'Status' => 'Pending',
            'type_Leave_idtype_Leave' => $validated['type_Leave_idtype_Leave'],
        ]);

        return redirect()->route('LeaveSystem')->with('success', 'Leave request submitted.');
    }
}
