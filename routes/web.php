<?php

use App\Http\Controllers\HRcontroller;
use App\Http\Controllers\TLcontroller;
use App\Http\Controllers\Empcontroller;
use App\Http\Controllers\HrDashboardController;
use App\Http\Controllers\HrProfileOverviewEmployeeController;
use App\Http\Controllers\MDcontroller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeaveSystemController;
use App\Http\Controllers\AttendanceEmpController;
use App\Http\Controllers\TaskEmployeeController;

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
    Route::get('/hr/HrDashboard', [HrDashboardController::class, 'index'])->name('HrDashboard');
    Route::get('/hr/addEmp', [HRcontroller::class, 'addEmp'])->name('addEmp');
    Route::get('/{id}/HrProfileOverviewEmployee' , [HrProfileOverviewEmployeeController::class, 'index'])->name('Profile_Overview');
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
            Route::get('/md/employee', [MDcontroller::class, 'MDEmployee'])->name('MDEmployee');
            Route::get('/md/leave', [MDcontroller::class, 'MDLeave'])->name('MDLeave');
            Route::get('/md/team', [MDcontroller::class, 'MDTeam'])->name('MDTeam');
            Route::get('/md/team/create', [MDcontroller::class, 'MDCreateTeam'])->name('MDCreateTeam');
            Route::post('/md/team/create', [MDcontroller::class, 'MDTeamStore'])->name('MDTeamStore');
            Route::get('/md/project', [MDcontroller::class, 'MDProject'])->name('MDProject');
            Route::get('/md/project/create', [MDcontroller::class, 'MDCreateProject'])->name('MDCreateProject');
            Route::post('/md/project/create', [MDcontroller::class, 'MDProjectStore'])->name('MDProjectStore');
            Route::get('/md/employee/{id}', [MDcontroller::class, 'MDEmployeeDetail'])->name('MDEmployeeDetail');
            Route::get('/md/team/{id}', [MDcontroller::class, 'MDTeamDetail'])->name('MDTeamDetail');
            Route::get('/md/project/{id}', [MDcontroller::class, 'MDProjectDetail'])->name('MDProjectDetail');
            Route::post('/md/project/{id}/update',[MDcontroller::class, 'MDProjectUpdate'])->name('MDProjectUpdate');
            Route::get('/md/employee/info/{id}', [MDcontroller::class, 'MDEmployeeInfo'])->name('MDEmployeeInfo');
});
        
        Route::middleware(['auth','role:R004'])->group(function () {
            Route::get('/emp/dashboard', [Empcontroller::class, 'dashboard'])->name('EmpDashboard');        
            Route::get('/emp/leave', [LeaveSystemController::class, 'index'])->name('LeaveSystem');
            Route::post('/emp/leave', [LeaveSystemController::class, 'store'])->name('leave.store');
            Route::get('/emp/Attendance', [AttendanceEmpController::class, 'index'])->name('EmpAttendance');
            Route::get('/emp/Task', [TaskEmployeeController::class, 'index'])->name('EmpTask');
        });

        

require __DIR__.'/settings.php';
