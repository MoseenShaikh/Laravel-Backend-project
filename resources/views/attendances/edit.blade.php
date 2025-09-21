@extends('layouts.app')

@section('content')
<h2>Edit Attendance</h2>
<form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control" required>
            @foreach($employees as $employee)
            <option value="{{ $employee->id }}" {{ $attendance->employee_id == $employee->id ? 'selected' : '' }}>
                {{ $employee->name }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" value="{{ $attendance->date }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="Present" {{ $attendance->status == 'Present' ? 'selected' : '' }}>Present</option>
            <option value="Absent" {{ $attendance->status == 'Absent' ? 'selected' : '' }}>Absent</option>
        </select>
    </div>
    <button class="btn btn-success">Update</button>
</form>
@endsection
