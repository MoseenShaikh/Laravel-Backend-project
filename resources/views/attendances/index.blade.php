@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Attendance Records</h2>
    <a class="btn btn-primary" href="{{ route('attendances.create') }}">Mark Attendance</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Employee</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($attendances as $attendance)
        <tr>
            <td>{{ $attendance->id }}</td>
            <td>{{ $attendance->employee->name ?? 'N/A' }}</td>
            <td>{{ $attendance->date }}</td>
            <td>{{ $attendance->status }}</td>
            <td>
                <a class="btn btn-warning btn-sm" href="{{ route('attendances.edit', $attendance->id) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
