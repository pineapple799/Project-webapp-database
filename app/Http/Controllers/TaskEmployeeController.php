<?php

namespace App\Http\Controllers;

use App\Models\Taskassignment;
use Illuminate\Support\Facades\Auth;

class TaskEmployeeController extends Controller
{
    public function index()
    {
        $Tasks = Taskassignment::with('task')->get();

        return view('EmpTasks', compact('Tasks'));
    }

public function show($id)
{
    $assignment = Taskassignment::with([
        'task.project'
    ])
    ->where('Task_idTask', $id)
    ->first();

    if (!$assignment) {
        return "ไม่พบ TaskAssignment ของ Task ID: " . $id;
    }

    $task = $assignment->task;

    return view(
        'emp_task_detail',
        compact('task', 'assignment')
    );
}
}