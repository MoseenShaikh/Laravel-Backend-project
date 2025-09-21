@extends('layouts.app')

@section('content')
<h2>Edit Salary</h2>
<form action="{{ route('salaries.update', $salary->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control" required>
            @foreach($employees as $employee)
            <option value="{{ $employee->id }}" {{ $salary->employee_id == $employee->id ? 'selected' : '' }}>
                {{ $employee->name }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Month</label>
        <input type="month" name="month" value="{{ $salary->month }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Amount</label>
        <input type="number" name="amount" value="{{ $salary->amount }}" class="form-control" required>
    </div>
    <button class="btn btn-success">Update</button>
</form>
@endsection
