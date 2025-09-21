@extends('layouts.app')

@section('content')
<h2>Edit Department</h2>
<form action="{{ route('departments.update', $department->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ $department->name }}" class="form-control" required>
    </div>
    <button class="btn btn-success">Update</button>
</form>
@endsection
