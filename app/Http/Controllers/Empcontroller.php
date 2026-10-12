<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Empcontroller extends Controller
{
    //
    public function dashboard() {
        return view ('Emp.EmpDashboard') ; 
    }
}
