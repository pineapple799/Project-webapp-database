<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveRequest;
class LeaveSystemController extends Controller
{
    public function index() {
        $LeaveRequests = LeaveRequest::all();
        return view('EmpLeaveRequest', compact('LeaveRequests'));
    }
    
    public function update() {
        
    }
}
