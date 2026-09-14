<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class HRcontroller extends Controller
{
    //

    public function addEmp() {
        return view('HR.addEmp');
    }

    public function dashboard() {
        return view('HR.HrDashboard');
    }

    public function store(Request $request)
    {
        try{
            $validated = $request->validate([
            'employee_Fname' => 'required|string|max:45',
            'employee_Lname' => 'required|string|max:45',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|unique:employees,email',
            'password' => 'required|min:8',
            'gender' => 'string',
            'address' => 'required|string',
            'card_id' => 'required|string|size:13|unique:employees,card_id',
            'idRole' => 'required',
            'idTeam' => 'required',
        ]);

            $Employee = new Employee();
            $lastNumber = Employee::selectRaw("MAX(CAST(SUBSTR(idEmployee, 4) AS INTEGER)) as max_number")->value('max_number');
            $number = ($lastNumber ?? 0) + 1;
            $Employee->idEmployee = 'EMP' . str_pad($number, 3, '0', STR_PAD_LEFT);

            $Employee->employee_Fname = $validated['employee_Fname'];
            $Employee->employee_Lname = $validated['employee_Lname'];
            $Employee->phone = $validated['phone'];
            $Employee->email = $validated['email'];
            $Employee->password = $validated['password'];
            $Employee->gender = $validated['gender'];
            $Employee->address = $validated['address'];
            $Employee->card_id = $validated['card_id'];
            $Employee->idRole = $validated['idRole'];
            $Employee->idTeam = $validated['idTeam'];

            $Employee->save();
            
        return redirect()->route('HrDashboard')->with('success', 'เพิ่มพนักงานเรียบร้อยแล้ว');    
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาด กรุณากรอก '.$e->getMessage() .  'ให้ถูกต้อง');
        }
        
    }

    

}
