@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Employee Details</h2>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary mb-3">Back to List</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $employee->id }}</td>
        </tr>
        <tr>
            <th>Name</th>
            <td>{{ $employee->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $employee->email }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $employee->phone }}</td>
        </tr>
        <tr>
            <th>Department</th>
            <td>{{ $employee->department->name ?? 'N/A' }}</td>
        </tr>
    </table>
</div>
@endsection
