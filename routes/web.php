<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HrEmployeeLeaveHistoryController;
use App\Http\Controllers\EmployeeEmployeeLeaveHistoryController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\TaskEmployeeController;
use App\Http\Controllers\Empcontroller;


// Home
Route::view('/', 'HrDashboard')->name('home');


// HR Employee Leave History
Route::get('/HrEmployeeLeaveHistory', [HrEmployeeLeaveHistoryController::class, 'index'])
    ->name('HrEmployeeLeaveHistory');

// Employee Employee Leave History
Route::get('/EmployeeEmployeeLeaveHistory', [EmployeeEmployeeLeaveHistoryController::class, 'index'])
    ->name('EmployeeEmployeeLeaveHistory');

Route::get(
    '/emp/Task',
    [TaskEmployeeController::class, 'index']
)->name('EmpTask');

// Task Detail
Route::get(
    '/emp/Task/{id}',
    [TaskEmployeeController::class, 'show']
)->name('EmpTaskDetail');

// Team Leader Attendance
Route::get('/TeamLeaderAttendance', [EmployeeAttendanceController::class, 'teamLeader'])
    ->name('teamLeader.attendance');


// Clock In
Route::post('/Attendance/clock-in', [EmployeeAttendanceController::class, 'clockIn'])
    ->name('attendance.clockIn');


// Clock Out
Route::post('/Attendance/clock-out', [EmployeeAttendanceController::class, 'clockOut'])
    ->name('attendance.clockOut');

// Laravel Authentication Dashboard
Route::middleware(['auth', 'verified'])->group(function () {

    Route::view('dashboard', 'dashboard')
        ->name('dashboard');

});


require __DIR__.'/settings.php';