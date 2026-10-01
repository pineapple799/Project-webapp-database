<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeAttendanceController extends Controller
{
    public function index(Request $request)
    {
        return $this->showAttendance('EmployeeTimeAttendanceSystem');
    }

    public function teamLeader()
    {
        return $this->showAttendance('TeamLeaderTimeAttendanceSystem');
    }

    private function showAttendance($view)
    {
        // ใช้ EMP001 ทดสอบก่อน
        $employeeId = session('idEmployee') ?? 'EMP001';

        $today = Carbon::today();

        // Attendance วันนี้
        $todayAttendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereDate('Date', $today)
            ->first();

        // Attendance ย้อนหลัง
        $recentAttendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->orderBy('Date', 'desc')
            ->limit(4)
            ->get();

        // Attendance สัปดาห์นี้
        $weekAttendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereBetween('Date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->get();

        $totalMinutes = 0;
        $overtimeMinutes = 0;
        $lateCount = 0;

        foreach ($weekAttendance as $attendance) {

            if ($attendance->check_in && $attendance->check_out) {

                $in = Carbon::parse($attendance->check_in);
                $out = Carbon::parse($attendance->check_out);

                $minutes = $in->diffInMinutes($out);

                $totalMinutes += $minutes;

                // ทำงานเกิน 8 ชั่วโมง = Overtime
                if ($minutes > 480) {
                    $overtimeMinutes += $minutes - 480;
                }
            }

            // เข้างานหลัง 09:00 = Late
            if ($attendance->check_in) {

                $checkIn = Carbon::parse($attendance->check_in);

                if ($checkIn->format('H:i') > '09:00') {
                    $lateCount++;
                }
            }
        }

        $totalHours = $this->formatMinutes($totalMinutes);
        $overtime = $this->formatMinutes($overtimeMinutes);

        return view($view, compact(
            'todayAttendance',
            'recentAttendance',
            'totalHours',
            'overtime',
            'lateCount'
        ));
    }


    public function clockIn(Request $request)
    {
        // ใช้ EMP001 ทดสอบก่อน
        $employeeId = session('idEmployee') ?? 'EMP001';

        $today = Carbon::today();

        // เช็กว่าเข้างานวันนี้ไปแล้วหรือยัง
        $existing = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereDate('Date', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already clocked in.');
        }

        // หา ID ล่าสุด เช่น AD0072
        $lastAttendance = DB::table('Attendance')
            ->orderByDesc('idAttendance')
            ->first();

        if ($lastAttendance) {
            $lastNumber = (int) substr($lastAttendance->idAttendance, 2);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        // สร้าง ID เช่น AD0073
        $newAttendanceId = 'AD' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        DB::table('Attendance')->insert([
            'idAttendance' => $newAttendanceId,
            'idEmployee' => $employeeId,
            'Date' => $today,
            'check_in' => Carbon::now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Clock in successful.');
    }


    public function clockOut(Request $request)
    {
        $employeeId = session('idEmployee') ?? 'EMP001';

        $today = Carbon::today();

        $attendance = DB::table('Attendance')
            ->where('idEmployee', $employeeId)
            ->whereDate('Date', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Please clock in first.');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'You have already clocked out.');
        }

        DB::table('Attendance')
            ->where('idAttendance', $attendance->idAttendance)
            ->update([
                'check_out' => Carbon::now()->format('H:i:s'),
            ]);

        return back()->with('success', 'Clock out successful.');
    }


    private function formatMinutes($minutes)
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        return $hours . 'h ' . $mins . 'm';
    }
}