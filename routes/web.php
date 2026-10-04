<?php

use App\Http\Controllers\HRcontroller;
use App\Http\Controllers\TLcontroller;
use App\Http\Controllers\Empcontroller;
use App\Http\Controllers\MDcontroller;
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
        return redirect()->route('MdDashboard');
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
    
    Route::get('/tl/myproject', [TLcontroller::class, 'myProject'])->name('TLmyProject');  
    Route::get('/tl/addTask/{idProject}', [TLcontroller::class, 'addTask'])->name('TLaddTask');  
    Route::post('/tl/addTask/store', [TLcontroller::class, 'TL_store'])->name('TLstore');        
    Route::delete('/tl/task/{idTask}', [TLcontroller::class, 'deleteTask'])->name('TLdeleteTask');
    
    Route::get('/tl/assignTask', [TLcontroller::class, 'assignTask'])->name('TLassignTask');  
    Route::get('/tl/TLassignToEmp/{idProject}', [TLcontroller::class, 'assignToEmp'])->name('TLassignToEmp');        
    Route::post('/tl/TLassignToEmp/assign_store', [TLcontroller::class, 'assign_store'])->name('TLassign_store');        
    });


Route::middleware(['auth' , 'role:R003'])->group(function () {
    Route::get('/md/dashboard', [MDcontroller::class, "dashboard"])->name('MdDashboard');
    
    });

Route::middleware(['auth','role:R004'])->group(function () {
    Route::get('/emp/dashboard', [Empcontroller::class, 'dashboard'])->name('EmpDashboard');        

});

        

require __DIR__.'/settings.php';