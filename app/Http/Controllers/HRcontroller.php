<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class HRcontroller extends Controller
{
    public function addEmp()
    {
        return view('HR.addEmp');
    }

    public function dashboard()
    {
        return view('HR.HrDashboard');
    }


    public function management()
    {
        $requestCount = 12;
        $approvalCount = 5;
        $onLeaveCount = 3;
        $attendances = [];

        return view('HR.HrManagement', compact('requestCount', 'approvalCount', 'onLeaveCount', 'attendances'));
    }

    public function approve(string $empId)
    {
        return back()->with('success', "อนุมัติคำขอลาของ {$empId} เรียบร้อยแล้ว");
    }

    public function reject(string $empId)
    {
        return back()->with('success', "ปฏิเสธคำขอลาของ {$empId} เรียบร้อยแล้ว");
    }


    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'employee_Fname' => 'required|string|max:45',
                'employee_Lname' => 'required|string|max:45',
                'phone' => 'required|string|max:15',
                'email' => 'required|email|unique:Employee,email',
                'password' => 'required|min:4',
                'gender' => 'required|string',
                'address' => 'required|string',
                'manager' => 'required|string',
                'primary_department' => 'required|string',
                'idRole' => 'required|string',
                'idTeam' => 'required|string',
            ]);

            DB::beginTransaction();

            $employee = new Employee();

            $lastNumber = Employee::selectRaw("MAX(CAST(SUBSTR(idEmployee, 4) AS INTEGER)) as max_number")->value('max_number');

            $number = ($lastNumber ?? 0) + 1;

            $employee->idEmployee = 'EMP' . str_pad($number, 3, '0', STR_PAD_LEFT);
            $employee->Employee_Fname = $validated['employee_Fname'];
            $employee->Employee_Lname = $validated['employee_Lname'];
            $employee->phone = $validated['phone'];
            $employee->email = $validated['email'];
            $employee->gender = $validated['gender'];
            $employee->manager_id = $validated['manager'];

            $employee->password_hash = Hash::make($validated['password']);
            $employee->Primary_Department_id = $validated['primary_department'];
            $employee->address = $validated['address'];
            $employee->idRole = $validated['idRole'];

            $employee->save();

            // Member::create([
            //     'idMember'            => 'MEM' . str_pad($number, 3, '0', STR_PAD_LEFT),
            //     'Employee_idEmployee' => $employee->idEmployee,
            //     'Team_idTeam'         => $validated['idTeam'],
            //     'Joined_at'           => now()->toDateString(),
            //     'Is_primary'          => 1,
            // ]);

            DB::commit();

            return redirect()
                ->route('HrDashboard')
                ->with('success', 'เพิ่มพนักงานเรียบร้อยแล้ว');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('addEmp store() failed: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'เกิดข้อผิดพลาด กรุณาตรวจสอบข้อมูลอีกครั้ง - ' . $e->getMessage());
        }
    }
}