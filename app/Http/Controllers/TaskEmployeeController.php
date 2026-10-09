<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Taskassignment;
use Illuminate\Support\Facades\Auth;

class TaskEmployeeController extends Controller
{
    public function index(Request $request)
{
    $allTasks = Taskassignment::with('task')
        ->where('Employee_idEmployee', Auth::user()->idEmployee)
        ->get();

    $pendingCount = $allTasks->where('task.Status', 'Pending')->count();
    $submittedCount = $allTasks->where('task.Status', 'Submitted')->count();
    $approvedCount = $allTasks->where('task.Status', 'Approved')->count();

    $Tasks = $request->filled('status')
        ? $allTasks->where('task.Status', $request->status)
        : $allTasks;

    return view('Emp.EmpTasks', compact('Tasks', 'allTasks', 'pendingCount', 'submittedCount', 'approvedCount'));
}
}
