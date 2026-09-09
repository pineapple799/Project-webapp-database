<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class HRcontroller extends Controller
{
    //
    public function dashboard() {
        // $order = Employee::all() ; 
        return view('HR.addEmp');
    }
}
