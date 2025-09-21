@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Employees</h2>
    <a class="btn btn-primary" href="{{ route('employees.create') }}">Add Employee</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->email }}</td>
            <td>{{ $employee->department->name ?? 'N/A' }}</td>
            <td>
                <a class="btn btn-info btn-sm" href="{{ route('employees.show', $employee->id) }}">View</a>
                <a class="btn btn-warning btn-sm" href="{{ route('employees.edit', $employee->id) }}">Edit</a>
                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this employee?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
