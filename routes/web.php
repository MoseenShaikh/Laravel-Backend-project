<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;
use App\Models\Company;
use App\Http\Controllers\LocationController;



use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SalaryController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('Home'); // or redirect to employees.index
});

// Example route for locations (if needed)
Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');

// =================== Employees Module ===================
Route::resource('employees', EmployeeController::class);

// =================== Departments Module ===================
Route::resource('departments', DepartmentController::class);

// =================== Attendance Module ===================
Route::resource('attendances', AttendanceController::class);

// =================== Salary / Payroll Module ===================
Route::resource('salaries', SalaryController::class);

// You can add more routes here as needed


Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employee.create');
Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employee.store');
Route::get('/employee/edit/{id}', [EmployeeController::class, 'edit'])->name('employee.edit');
Route::post('/employee/update/{id}', [EmployeeController::class, 'update'])->name('employee.update');
Route::delete('/employee/delete/{id}', [EmployeeController::class, 'destroy'])->name('employee.delete');
Route::resource('departments', DepartmentController::class);
Route::resource('attendances', AttendanceController::class);
Route::resource('salaries', SalaryController::class);
