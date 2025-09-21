@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Departments</h2>
    <a class="btn btn-primary" href="{{ route('departments.create') }}">Add Department</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($departments as $department)
        <tr>
            <td>{{ $department->id }}</td>
            <td>{{ $department->name }}</td>
            <td>
                <a class="btn btn-info btn-sm" href="{{ route('departments.show', $department->id) }}">View</a>
                <a class="btn btn-warning btn-sm" href="{{ route('departments.edit', $department->id) }}">Edit</a>
                <form action="{{ route('departments.destroy', $department->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this department?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
