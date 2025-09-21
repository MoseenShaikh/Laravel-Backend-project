@extends('layouts.app')

@section('content')
<h2>Add Salary</h2>
<form action="{{ route('salaries.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control" required>
            @foreach($employees as $employee)
            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Month</label>
        <input type="month" name="month" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Amount</label>
        <input type="number" name="amount" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
</form>
@endsection
