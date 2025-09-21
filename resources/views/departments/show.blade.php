@extends('layouts.app')

@section('content')
<h2>Department Details</h2>
<p><strong>ID:</strong> {{ $department->id }}</p>
<p><strong>Name:</strong> {{ $department->name }}</p>
<a class="btn btn-primary" href="{{ route('departments.index') }}">Back</a>
@endsection
