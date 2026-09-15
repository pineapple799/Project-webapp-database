<?php

use App\Http\Controllers\HRcontroller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HrDashboardController;
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('addEmp')
        : view('pages.auth.login');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/HR/addEmp', [HRcontroller::class, 'dashboard'])->name('addEmp');
});

Route::get('/test-auth', function () {
    return [
        'logged_in' => Auth::check(),
        'user' => Auth::user(),
    ];
});

Route::get('/hrdashboard', [HrDashboardController::class, 'index']);

require __DIR__.'/settings.php';
