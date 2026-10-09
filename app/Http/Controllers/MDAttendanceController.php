<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MDAttendanceController extends Controller
{
    public function MDAttendance()
    {
        $employeeId = Auth::user()->idEmployee;
        $todayAttendance = Attendance::where('idEmployee', $employeeId)
            ->whereDate('Date', today())
            ->first();
        $attendances = Attendance::where('idEmployee', $employeeId)
            ->orderByDesc('Date')
            ->paginate(15)
            ->withQueryString();

        return view('MD.MDAttendance', compact('todayAttendance', 'attendances'));
    }

    public function MDAttendanceClockIn()
    {
        $employeeId = Auth::user()->idEmployee;

        $recorded = DB::transaction(function () use ($employeeId): bool {
            Employee::where('idEmployee', $employeeId)->lockForUpdate()->firstOrFail();

            $attendance = Attendance::where('idEmployee', $employeeId)
                ->whereDate('Date', today())
                ->lockForUpdate()
                ->first();

            if ($attendance && $attendance->check_in) {
                return false;
            }

            if ($attendance) {
                $attendance->update(['check_in' => now()->format('H:i:s')]);
            } else {
                Attendance::create([
                    'idEmployee' => $employeeId,
                    'Date' => today(),
                    'check_in' => now()->format('H:i:s'),
                ]);
            }

            return true;
        });

        return back()->with(
            $recorded ? 'success' : 'error',
            $recorded ? 'Clock-in recorded successfully.' : 'You have already clocked in today.'
        );
    }

    public function MDAttendanceClockOut()
    {
        $employeeId = Auth::user()->idEmployee;
        $recorded = DB::transaction(function () use ($employeeId): bool {
            $attendance = Attendance::where('idEmployee', $employeeId)
                ->whereDate('Date', today())
                ->lockForUpdate()
                ->first();

            if (! $attendance || ! $attendance->check_in || $attendance->check_out) {
                return false;
            }

            $attendance->update(['check_out' => now()->format('H:i:s')]);

            return true;
        });

        return back()->with(
            $recorded ? 'success' : 'error',
            $recorded ? 'Clock-out recorded successfully.' : 'Clock in first, and make sure you have not already clocked out.'
        );
    }

}
