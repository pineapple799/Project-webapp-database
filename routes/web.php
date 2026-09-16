<?php

use App\Http\Controllers\HRcontroller;
use App\Http\Controllers\TLcontroller;
use App\Http\Controllers\Empcontroller;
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
    if ($user->idRole === 'R004') {
        return redirect()->route('EmpDashboard');
    }

    // if ($user->idRole === 'R03') {
    //     return redirect()->route('EmpDashboard');
    // }

    abort(403);
    

})->name('home');


Route::middleware(['auth','role:R001'])->group(function () {
    Route::get('/HR/dashboard', [HRcontroller::class, 'dashboard']) ->name('HrDashboard');
    Route::get('/HR/addEmp', [HRcontroller::class, 'addEmp'])->name('addEmp');
    Route::post('/HR/addEmployee', [HRcontroller::class, "store"])->name('employees.store');
    Route::get('/HR/management', [HRcontroller::class, 'management'])->name('HrManagement');
    
    });
    
        
Route::middleware(['auth','role:R002'])->group(function () {
    Route::get('/TL/dashboard', [TLcontroller::class, 'dashboard'])->name('TLDashboard');        
        
    });


Route::middleware(['auth','role:R003'])->group(function () {
    Route::get('/Emp/dashboard', [Empcontroller::class, 'dashboard'])->name('EmpDashboard');        
        
    });


    // Route::middleware(['auth' , 'role:R03'])->group(function () {
        
    //     });
        
// Route::middleware(['auth', 'role:HR'])->group(function () {

//     Route::get('/HR/addEmp', function () {
//         return view('HR.addEmp');
//     })->name('HR.addEmp');

// });

require __DIR__.'/settings.php';