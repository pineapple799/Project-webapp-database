<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Taskassignment;
use Illuminate\Support\Facades\Auth;

class TaskEmployeeController extends Controller
{
    public function index() {
        $Tasks = Taskassignment::with('task')->where('Employee_idEmployee', Auth::user()->idEmployee)->get();
        return view("Emp.EmpTasks", compact('Tasks'));
    }
}
