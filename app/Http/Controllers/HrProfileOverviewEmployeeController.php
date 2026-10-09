<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\Auth;

class HrProfileOverviewEmployeeController extends Controller
{
    public function index($id)
    {

        $employee = Employee::with(['department', 'role'])->findOrFail($id);
        $fullname = trim($employee->Employee_Fname . ' ' . $employee->Employee_Lname);
        $initials = $this->initials($fullname);
        return view('HR.HrProfileOverviewEmployee', compact('employee', 'initials'));
    }
    private function initials(?string $name): string
    {
        if (! $name) {
            return '?';
        }

        $parts = explode(' ', trim($name));

        return strtoupper(substr($parts[0], 0, 1).substr($parts[1] ?? '', 0, 1));
    }
}
