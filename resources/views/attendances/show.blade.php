@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Attendance Details</h2>
    <a href="{{ route('attendances.index') }}" class="btn btn-secondary mb-3">Back to List</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $attendance->id }}</td>
        </tr>
        <tr>
            <th>Employee</th>
            <td>{{ $attendance->employee->name }}</td>
        </tr>
        <tr>
            <th>Date</th>
            <td>{{ $attendance->date }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ ucfirst($attendance->status) }}</td>
        </tr>
    </table>
</div>
@endsection
