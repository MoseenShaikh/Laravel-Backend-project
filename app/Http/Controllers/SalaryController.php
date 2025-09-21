<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;
use App\Models\Employee;
use App\Models\Attendance;

class SalaryController extends Controller
{
    // List all salaries
    public function index()
    {
        $salaries = Salary::with('employee')->get();
        return view('salaries.index', compact('salaries'));
    }

    // Show form to create a new salary
    public function create()
    {
        $employees = Employee::all();
        return view('salaries.create', compact('employees'));
    }

    // Store salary in database
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required',
            'total_days' => 'required|integer|min:1',
            'present_days' => 'required|integer|min:0',
            'amount' => 'required|numeric|min:0',
        ]);

        Salary::create([
            'employee_id' => $request->employee_id,
            'month' => $request->month,
            'total_days' => $request->total_days,
            'present_days' => $request->present_days,
            'amount' => $request->amount,
        ]);

        return redirect()->route('salaries.index')->with('success', 'Salary added successfully!');
    }

    // Show salary slip
    public function show(Salary $salary)
    {
        return view('salaries.show', compact('salary'));
    }

    // Show form to edit salary
    public function edit(Salary $salary)
    {
        $employees = Employee::all();
        return view('salaries.edit', compact('salary', 'employees'));
    }

    // Update salary
    public function update(Request $request, Salary $salary)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required',
            'total_days' => 'required|integer|min:1',
            'present_days' => 'required|integer|min:0',
            'amount' => 'required|numeric|min:0',
        ]);

        $salary->update([
            'employee_id' => $request->employee_id,
            'month' => $request->month,
            'total_days' => $request->total_days,
            'present_days' => $request->present_days,
            'amount' => $request->amount,
        ]);

        return redirect()->route('salaries.index')->with('success', 'Salary updated successfully!');
    }

    // Delete salary
    public function destroy(Salary $salary)
    {
        $salary->delete();
        return redirect()->route('salaries.index')->with('success', 'Salary deleted successfully!');
    }
}
