<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TLcontroller extends Controller
{
    //
    public function dashboard() {
        return view('TeamLeader.TLDashboard');
    }
}
