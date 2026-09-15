<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Contracts\View\View;

class HRcontroller extends Controller
{
    //
    public function dashboard(): View
    {
        // $order = Employee::all() ;
        return view('HR.addEmp');
    }

    
}
