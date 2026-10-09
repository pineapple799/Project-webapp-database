<?php

use App\Http\Controllers\HRcontroller;
use App\Http\Controllers\TLcontroller;
use App\Http\Controllers\Empcontroller;
use App\Http\Controllers\MDcontroller;
use App\Http\Controllers\MDEmployeeController;
use App\Http\Controllers\MDAttendanceController;
use App\Http\Controllers\MDLeaveController;
use App\Http\Controllers\MDTeamController;
use App\Http\Controllers\MDProjectController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    if (!Auth::check()) {
        return view('pages.auth.login');
    }

    $user = Auth::user();
    if ($user->idRole === 'R001') {
        return redirect()->route('HrDashboard');
    }
    if ($user->idRole === 'R002') {
        return redirect()->route('TLDashboard');
    }
    if ($user->idRole === 'R003') {
        return redirect()->route('MDashboard');
    }
    if ($user->idRole === 'R004') {
        return redirect()->route('EmpDashboard');
    }

    abort(403);
    

})->name('home');


Route::middleware(['auth','role:R001'])->group(function () {
    //--------------------------------------- GOGO ----------------------------------------------------
    Route::get('/hr/dashboard', [HRcontroller::class, 'dashboard']) ->name('HrDashboard');
    Route::get('/hr/addEmp', [HRcontroller::class, 'addEmp'])->name('addEmp');
    Route::post('/hr/addEmployee', [HRcontroller::class, "Emp_store"])->name('employees.store');
    Route::get('/hr/management', [HRcontroller::class, 'management'])->name('HrManagement');
    Route::get('/hr/editdashboard', [HRcontroller::class, 'editdashboard'])->name('HrEditDashboard');
    Route::get('/hr/edit/{Employee}', [HRcontroller::class, 'edit'])->name('HrEdit');
    
    
    //---------------------------------------- Update -------------------------------------------------
    Route::post('/hr/leave/{leaveRequest}/approved', [HRcontroller::class, 'approved'])->name('leave.approved');
    Route::post('/hr/leave/{leaveRequest}/reject', [HRcontroller::class, 'reject'])->name('leave.reject');
    Route::put('/hr/edit/{Employee}', [HRcontroller::class, 'update'])->name('HrUpdate');
    
    

    
    
    });
    
    
        Route::middleware(['auth','role:R002'])->group(function () {
            Route::get('/tl/dashboard', [TLcontroller::class, 'dashboard'])->name('TLDashboard');        
        
        });
        
        
        Route::middleware(['auth', 'role:R003'])->group(function () {
            Route::get('/md/dashboard', [MDcontroller::class, 'dashboard'])->name('MDashboard');
            Route::get('/md/employee', [MDEmployeeController::class, 'MDEmployee'])->name('MDEmployee');
            Route::get('/md/attendance', [MDAttendanceController::class, 'MDAttendance'])->name('MDAttendance');
            Route::post('/md/attendance/clock-in', [MDAttendanceController::class, 'MDAttendanceClockIn'])->name('MDAttendanceClockIn');
            Route::post('/md/attendance/clock-out', [MDAttendanceController::class, 'MDAttendanceClockOut'])->name('MDAttendanceClockOut');
            Route::get('/md/leave', [MDLeaveController::class, 'MDLeave'])->name('MDLeave');
            Route::post('/md/leave', [MDLeaveController::class, 'MDLeaveStore'])->name('MDLeaveStore');
            Route::get('/md/leave/approvals', [MDLeaveController::class, 'MDLeaveApprovals'])->name('MDLeaveApprovals');
            Route::post('/md/leave/{id}/approve', [MDLeaveController::class, 'MDLeaveApprove'])->name('MDLeaveApprove');
            Route::post('/md/leave/{id}/reject', [MDLeaveController::class, 'MDLeaveReject'])->name('MDLeaveReject');
            Route::get('/md/team', [MDTeamController::class, 'MDTeam'])->name('MDTeam');
            Route::get('/md/team/create', [MDTeamController::class, 'MDCreateTeam'])->name('MDCreateTeam');
            Route::post('/md/team/create', [MDTeamController::class, 'MDTeamStore'])->name('MDTeamStore');
            Route::get('/md/team/{id}/edit', [MDTeamController::class, 'MDTeamEdit'])->name('MDTeamEdit');
            Route::put('/md/team/{id}', [MDTeamController::class, 'MDTeamUpdate'])->name('MDTeamUpdate');
            Route::delete('/md/team/{id}', [MDTeamController::class, 'MDTeamDelete'])->name('MDTeamDelete');
            Route::get('/md/project', [MDProjectController::class, 'MDProject'])->name('MDProject');
            Route::get('/md/project/create', [MDProjectController::class, 'MDCreateProject'])->name('MDCreateProject');
            Route::post('/md/project/create', [MDProjectController::class, 'MDProjectStore'])->name('MDProjectStore');
            Route::delete('/md/project/{id}', [MDProjectController::class, 'MDProjectDelete'])->name('MDProjectDelete');
            Route::get('/md/employee/{id}', [MDEmployeeController::class, 'MDEmployeeDetail'])->name('MDEmployeeDetail');
            Route::get('/md/team/{id}', [MDTeamController::class, 'MDTeamDetail'])->name('MDTeamDetail');
            Route::get('/md/project/{id}', [MDProjectController::class, 'MDProjectDetail'])->name('MDProjectDetail');
            Route::post('/md/project/{id}/update',[MDProjectController::class, 'MDProjectUpdate'])->name('MDProjectUpdate');
            Route::get('/md/employee/info/{id}', [MDEmployeeController::class, 'MDEmployeeInfo'])->name('MDEmployeeInfo');
});
        
        Route::middleware(['auth','role:R004'])->group(function () {
            Route::get('/emp/dashboard', [Empcontroller::class, 'dashboard'])->name('EmpDashboard');        
        
        });

        

require __DIR__.'/settings.php';
