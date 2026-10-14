<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MDAttendanceController
{
    public function MDAttendance()
    {
        $employeeId = Auth::user()->idEmployee;
        $todayAttendance = Attendance::where('idEmployee', $employeeId)->whereDate('Date', today())->first();
        $attendances = Attendance::where('idEmployee', $employeeId)->orderByDesc('Date') ->get();
        $todayDate = Carbon::today()->format('d/m/Y');
        $clockInDisplay = $todayAttendance?->check_in
            ? Carbon::parse($todayAttendance->check_in)->format('H:i')
            : 'Not recorded';
        $clockOutDisplay = $todayAttendance?->check_out
            ? Carbon::parse($todayAttendance->check_out)->format('H:i')
            : 'Not recorded';
        $attendances->each(function (Attendance $attendance): void {
            $attendance->date_display = $attendance->Date?->format('d/m/Y');
            $attendance->check_in_display = $attendance->check_in
                ? Carbon::parse($attendance->check_in)->format('H:i')
                : '—';
            $attendance->check_out_display = $attendance->check_out
                ? Carbon::parse($attendance->check_out)->format('H:i')
                : '—';
        });
        return view('MD.MDAttendance', compact('todayAttendance', 'attendances', 'todayDate', 'clockInDisplay', 'clockOutDisplay'));
    }
    public function MDAttendanceClockIn()
    {
        $employeeId = Auth::user()->idEmployee;
        $clockInTime = now()->format('H:i:s');
        if ($clockInTime < '06:00:00' || $clockInTime > '09:00:00') {
            return redirect()->route('MDAttendance')->with('error', 'Clock-in is available from 06:00 to 09:00.');
        }

        $recorded = DB::transaction(function () use ($employeeId, $clockInTime): bool {
            Employee::where('idEmployee', $employeeId)->lockForUpdate()->firstOrFail();
            $attendance = Attendance::where('idEmployee', $employeeId)->whereDate('Date', today())->lockForUpdate()->first();
            if ($attendance && $attendance->check_in) {
                return false;
            }
            if ($attendance) {
                $attendance->update(['check_in' => $clockInTime]);
            } else {
                Attendance::create([
                    'idEmployee' => $employeeId,
                    'Date' => today(),
                    'check_in' => $clockInTime,
                ]);
            }
            return true;
        });
        return redirect()->route('MDAttendance')->with(
            $recorded ? 'success' : 'error',
            $recorded ? 'Clock-in recorded successfully.' : 'You have already clocked in today.'
        );
    }

    public function MDAttendanceClockOut()
    {
        $employeeId = Auth::user()->idEmployee;
        $recorded = DB::transaction(function () use ($employeeId): bool {
            $attendance = Attendance::where('idEmployee', $employeeId)->whereDate('Date', today())->lockForUpdate()->first();
            if (! $attendance || ! $attendance->check_in || $attendance->check_out) {
                return false;
            }
            $attendance->update(['check_out' => now()->format('H:i:s')]);
            return true;
        });
        return redirect()->route('MDAttendance')->with(
            $recorded ? 'success' : 'error',
            $recorded ? 'Clock-out recorded successfully.' : 'Clock in first, and make sure you have not already clocked out.'
        );
    }
}
