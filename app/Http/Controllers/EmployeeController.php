<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        // If AJAX DataTables request, return JSON
        if ($request->ajax()) {
            $query = Employee::with(['company','manager'])->select('employees.*');

            // optional filters from the client
            if ($request->filled('company')) {
                $query->where('company_id', $request->company);
            }
            if ($request->filled('position')) {
                $query->where('position', 'like', '%' . $request->position . '%');
            }

            return DataTables::eloquent($query)
                ->addColumn('full_name', function($e) {
                    return $e->first_name . ' ' . ($e->last_name ?? '');
                })
                ->addColumn('company_name', fn($e) => $e->company?->name ?? '-')
                ->addColumn('manager_name', fn($e) => $e->manager?->first_name . ' ' . ($e->manager?->last_name ?? '') ?? '-')
                ->addColumn('actions', function($e) {
                    $edit = route('employees.edit', $e->id);
                    $del  = route('employees.destroy', $e->id);
                    $csrf = csrf_field();
                    $method = method_field('DELETE');

                    return '<a href="'.$edit.'" class="px-2 py-1 text-sm bg-blue-500 text-white rounded">Edit</a> '
                         . '<form style="display:inline" onsubmit="return confirm(\'Delete this employee?\')" method="POST" action="'.$del.'">'
                         . $csrf . $method
                         . '<button type="submit" class="px-2 py-1 text-sm bg-red-500 text-white rounded">Delete</button></form>';
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        // normal page load: pass companies for filter dropdown
        $companies = Company::orderBy('name')->get();
        return view('employees.index', compact('companies'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $managers = Employee::orderBy('first_name')->get(); // all employees can be managers
        return view('employees.create', compact('companies','managers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'manager_id' => 'nullable|exists:employees,id',
            'country' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,

        ]);

        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'Employee created.');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $companies = Company::orderBy('name')->get();
        // exclude the employee itself from manager list
        $managers = Employee::where('id', '<>', $employee->id)->orderBy('first_name')->get();
        return view('employees.edit', compact('employee','companies','managers'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email,'.$employee->id,
            'phone' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'manager_id' => 'nullable|exists:employees,id|not_in:'.$employee->id,
            'country' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,

        ]);

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Employee updated.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted.');
    }
}
