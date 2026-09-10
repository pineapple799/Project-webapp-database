<?php

use App\Http\Controllers\HRcontroller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('addEmp') : view('pages.auth.login'); })->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/HR/addEmp', [HRcontroller::class, 'dashboard'])->name('addEmp');
});

Route::post('/addEmployee', [HRcontroller::class, "store"])->name('employees.store');

Route::get('/test-auth', function () {
    return [
        'logged_in' => Auth::check(),
        'user' => Auth::user(),
    ];
});

require __DIR__.'/settings.php';