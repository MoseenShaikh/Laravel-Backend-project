@extends('layouts.app')

@section('content')
<h2>Mark Attendance</h2>
<form action="{{ route('attendances.store') }}" method="POST">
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
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
    </div>
    <button class="btn btn-success">Save</button>
</form>
@endsection
