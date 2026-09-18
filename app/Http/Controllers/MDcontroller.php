<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Http\Request;

class MDcontroller extends Controller
{
    //
    public function dashboard(){
        return view('MD.MdDashborad');
    }
}
