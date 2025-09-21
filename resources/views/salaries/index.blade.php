@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Salaries</h2>
    <a class="btn btn-primary" href="{{ route('salaries.create') }}">Add Salary</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Employee</th>
            <th>Month</th>
            <th>Amount</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($salaries as $salary)
        <tr>
            <td>{{ $salary->id }}</td>
            <td>{{ $salary->employee->name ?? 'N/A' }}</td>
            <td>{{ $salary->month }}</td>
            <td>{{ $salary->amount }}</td>
            <td>
                <a class="btn btn-info btn-sm" href="{{ route('salaries.show', $salary->id) }}">View</a>
                <a class="btn btn-warning btn-sm" href="{{ route('salaries.edit', $salary->id) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
