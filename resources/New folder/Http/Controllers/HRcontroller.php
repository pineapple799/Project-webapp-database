<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class HRcontroller extends Controller
{
    //
    public function dashboard()
    {
        // $order = Employee::all() ;
        return view('HR.addEmp');
    }
}
