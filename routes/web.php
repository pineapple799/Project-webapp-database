<?php
use App\Http\Controllers\MDcontroller;
use App\Http\Controllers\TaskEmployeeController;
use App\Http\Controllers\EMPcontroller;
use App\Http\Controllers\HRcontroller;
use App\Http\Controllers\TLcontroller;
use App\Http\Controllers\MDEmployeeController;
use App\Http\Controllers\MDAttendanceController;
use App\Http\Controllers\MDLeaveController;
use App\Http\Controllers\MDTeamController;
use App\Http\Controllers\MDProjectController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HrEmployeeLeaveHistoryController;
use App\Http\Controllers\EmployeeEmployeeLeaveHistoryController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\TaskEmployeeController;
use App\Http\Controllers\Empcontroller;

Route::get('/', function () {
    if (!Auth::check()) {
        return view('pages.auth.login');
    }

    $user = Auth::user();

    if ($user->idRole === 'R001') {
        return redirect()->route('HrDashboard');
    
    } elseif ($user->idRole === 'R002') {
        return redirect()->route('TLDashboard');
    
    } elseif ($user->idRole === 'R003') {
        return redirect()->route('MDashboard');
    
    } elseif ($user->idRole === 'R004') {
        return redirect()->route('EmpDashboard');
    
    } else {
        abort(403);
    }})->name('home');

// -------------------- HR (R001) --------------------
Route::middleware(['auth', 'role:R001'])->group(function () {
    Route::get('/hr/HrDashboard', [HRcontroller::class, 'hrDashboard'])->name('HrDashboard');
    Route::get('/hr/addEmp', [HRcontroller::class, 'addEmp'])->name('addEmp');
    Route::post('/hr/addEmployee', [HRcontroller::class, 'Emp_store'])->name('employees.store');
    Route::get('/hr/management', [HRcontroller::class, 'management'])->name('HrManagement');
    Route::get('/hr/editdashboard', [HRcontroller::class, 'editdashboard'])->name('HrEditDashboard');
    Route::get('/hr/edit/{Employee}', [HRcontroller::class, 'edit'])->name('HrEdit');
    Route::put('/hr/edit/{Employee}', [HRcontroller::class, 'update'])->name('HrUpdate');
    Route::post('/hr/leave/{leaveRequest}/approved', [HRcontroller::class, 'approved'])->name('leave.approved');
    Route::post('/hr/leave/{leaveRequest}/reject', [HRcontroller::class, 'reject'])->name('leave.reject');
    Route::put('/hr/edit/{Employee}', [HRcontroller::class, 'update'])->name('HrUpdate');
    
    

    
    Route::get('/HrEmployeeLeaveHistory', [HRcontroller::class, 'employeeLeaveHistory'])->name('HrEmployeeLeaveHistory');
    Route::get('/{id}/HrProfileOverviewEmployee', [HRcontroller::class, 'profileOverviewEmployee'])->name('Profile_Overview');
    
    Route::get('/hr/Attendance', [HRcontroller::class, 'hrAttendance'])->name('HRattendance');
    Route::post('/hr/attendance/clock-in', [HRcontroller::class, 'clockIn'])->name('HRattendance.clockIn');
    Route::post('/hr/attendance/clock-out', [HRcontroller::class, 'clockOut'])->name('HRattendance.clockOut');
    });
    
    // -------------------- Team Leader (R002) --------------------
    Route::middleware(['auth', 'role:R002'])->group(function () {
        Route::get('/tl/dashboard', [TLcontroller::class, 'dashboard'])->name('TLDashboard');
        Route::get('/tl/myproject', [TLcontroller::class, 'myProject'])->name('TLmyProject');
        Route::get('/tl/addTask/{idProject}', [TLcontroller::class, 'addTask'])->name('TLaddTask');
        Route::post('/tl/addTask/store', [TLcontroller::class, 'TL_store'])->name('TLstore');
        Route::delete('/tl/task/{idTask}', [TLcontroller::class, 'deleteTask'])->name('TLdeleteTask');
        Route::get('/tl/assignTask', [TLcontroller::class, 'assignTask'])->name('TLassignTask');
        Route::get('/tl/TLassignToEmp/{idProject}', [TLcontroller::class, 'assignToEmp'])->name('TLassignToEmp');
        Route::post('/tl/TLassignToEmp/assign_store', [TLcontroller::class, 'assign_store'])->name('TLassign_store');
        Route::get('/tl/management', [TLcontroller::class, 'management'])->name('TLManagement');
        Route::get('/tl/tasksubmissions', [TLcontroller::class, 'TaskManagement'])->name('TLapprovedTask');
        Route::post('/tl/task-submissions/{id}/approved', [TLcontroller::class, 'approvedTask'])->name('TLTaskSubmissionApproved');
        Route::post('/tl/task-submissions/{id}/reject', [TLcontroller::class, 'rejectTask'])->name('TLTaskSubmissionReject');

        Route::get('/tl/Attendance', [TLcontroller::class, 'teamLeaderAttendance'])->name('TLattendance');
        Route::post('/tl/attendance/clock-in', [TLcontroller::class, 'clockIn'])->name('TLattendance.clockIn');
        Route::post('/tl/attendance/clock-out', [TLcontroller::class, 'clockOut'])->name('TLattendance.clockOut');
        
        Route::get('/tl/leave', [TLcontroller::class, 'leave'])->name('TLLeaveSystem');
        Route::post('/tl/leave', [TLcontroller::class, 'leaveStore'])->name('TLleave.store');
        
        Route::post('/tl/leave/{leaveRequest}/approved', [HRcontroller::class, 'approved'])->name('TLleave.approved');
        Route::post('/tl/leave/{leaveRequest}/reject', [HRcontroller::class, 'reject'])->name('TLleave.reject');
        });

// -------------------- MD (R003) --------------------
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

    // -------------------- Team Leader (R002) --------------------
    Route::middleware(['auth', 'role:R002'])->group(function () {
        Route::get('/tl/dashboard', [TLcontroller::class, 'dashboard'])->name('TLDashboard');
        Route::get('/tl/myproject', [TLcontroller::class, 'myProject'])->name('TLmyProject');
        Route::get('/tl/addTask/{idProject}', [TLcontroller::class, 'addTask'])->name('TLaddTask');
        Route::post('/tl/addTask/store', [TLcontroller::class, 'TL_store'])->name('TLstore');
        Route::delete('/tl/task/{idTask}', [TLcontroller::class, 'deleteTask'])->name('TLdeleteTask');
        Route::get('/tl/assignTask', [TLcontroller::class, 'assignTask'])->name('TLassignTask');
        Route::get('/tl/TLassignToEmp/{idProject}', [TLcontroller::class, 'assignToEmp'])->name('TLassignToEmp');
        Route::post('/tl/TLassignToEmp/assign_store', [TLcontroller::class, 'assign_store'])->name('TLassign_store');
        Route::get('/tl/management', [TLcontroller::class, 'management'])->name('TLManagement');

        Route::get('/tl/Attendance', [TLcontroller::class, 'teamLeaderAttendance'])->name('TLattendance');
        Route::post('/tl/attendance/clock-in', [TLcontroller::class, 'clockIn'])->name('TLattendance.clockIn');
        Route::post('/tl/attendance/clock-out', [TLcontroller::class, 'clockOut'])->name('TLattendance.clockOut');

        Route::get('/tl/leave', [TLcontroller::class, 'leave'])->name('TLLeaveSystem');
        Route::post('/tl/leave', [TLcontroller::class, 'leaveStore'])->name('TLleave.store');

});

// -------------------- MD (R003) --------------------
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
        Route::get('/md/project', [MDProjectController::class, 'MDProject'])->name('MDProject');
        Route::get('/md/project/create', [MDProjectController::class, 'MDCreateProject'])->name('MDCreateProject');
        Route::post('/md/project/create', [MDProjectController::class, 'MDProjectStore'])->name('MDProjectStore');
        Route::get('/md/employee/{id}', [MDEmployeeController::class, 'MDEmployeeDetail'])->name('MDEmployeeDetail');
        Route::get('/md/team/{id}', [MDTeamController::class, 'MDTeamDetail'])->name('MDTeamDetail');
        Route::get('/md/project/{id}', [MDProjectController::class, 'MDProjectDetail'])->name('MDProjectDetail');
        Route::post('/md/project/{id}/update',[MDProjectController::class, 'MDProjectUpdate'])->name('MDProjectUpdate');
        Route::get('/md/employee/info/{id}', [MDEmployeeController::class, 'MDEmployeeInfo'])->name('MDEmployeeInfo');
    });

// Route::middleware(['auth', 'role:R003'])->group(function () {
//     Route::get('/md/dashboard', [MDcontroller::class, 'dashboard'])->name('MDashboard');
//     Route::get('/md/employee', [MDcontroller::class, 'MDEmployee'])->name('MDEmployee');
//     Route::get('/md/leave', [MDcontroller::class, 'MDLeave'])->name('MDLeave');
//     Route::get('/md/team', [MDcontroller::class, 'MDTeam'])->name('MDTeam');
//     Route::get('/md/team/create', [MDcontroller::class, 'MDCreateTeam'])->name('MDCreateTeam');
//     Route::post('/md/team/create', [MDcontroller::class, 'MDTeamStore'])->name('MDTeamStore');
//     Route::get('/md/project', [MDcontroller::class, 'MDProject'])->name('MDProject');
//     Route::get('/md/project/create', [MDcontroller::class, 'MDCreateProject'])->name('MDCreateProject');
//     Route::post('/md/project/create', [MDcontroller::class, 'MDProjectStore'])->name('MDProjectStore');
//     Route::get('/md/employee/{id}', [MDcontroller::class, 'MDEmployeeDetail'])->name('MDEmployeeDetail');
//     Route::get('/md/team/{id}', [MDcontroller::class, 'MDTeamDetail'])->name('MDTeamDetail');
//     Route::get('/md/project/{id}', [MDcontroller::class, 'MDProjectDetail'])->name('MDProjectDetail');
//     Route::post('/md/project/{id}/update', [MDcontroller::class, 'MDProjectUpdate'])->name('MDProjectUpdate');
//     Route::get('/md/employee/info/{id}', [MDcontroller::class, 'MDEmployeeInfo'])->name('MDEmployeeInfo');
// });

// -------------------- Employee (R004) --------------------
Route::middleware(['auth', 'role:R004'])->group(function () {
    Route::get('/emp/dashboard', [EMPcontroller::class, 'attendance'])->name('EmpDashboard');
    Route::get('/emp/attendance', [EMPcontroller::class, 'employeeAttendance'])->name('EmpAttendance');
    Route::get('/emp/task', [EMPcontroller::class, 'tasks'])->name('EmpTask');
    Route::get('/emp/attendance/system', [EMPcontroller::class, 'employeeAttendance'])->name('attendance');
    Route::post('/emp/attendance/clock-in', [EMPcontroller::class, 'clockIn'])->name('attendance.clockIn');
    Route::post('/emp/attendance/clock-out', [EMPcontroller::class, 'clockOut'])->name('attendance.clockOut');
    Route::get('/emp/leave', [EMPcontroller::class, 'leave'])->name('LeaveSystem');
    Route::post('/emp/leave', [EMPcontroller::class, 'leaveStore'])->name('leave.store');
    Route::get('/emp/leave/history', [EMPcontroller::class, 'employeeLeaveHistory'])->name('EmployeeEmployeeLeaveHistory');
    Route::get('/task/show/{idTask}', [EMPcontroller::class, 'taskShow'])->name('EmpTaskShow');
    Route::post('/task/show/{idTask}/submit', [EMPcontroller::class, 'submitTask'])->name('EmpTaskSubmit');
});

require __DIR__.'/settings.php';
    