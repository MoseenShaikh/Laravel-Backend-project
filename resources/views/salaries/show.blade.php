@extends('layouts.app')

@section('content')
<h2>Salary Details</h2>
<p><strong>Employee:</strong> {{ $salary->employee->name ?? 'N/A' }}</p>
<p><strong>Month:</strong> {{ $salary->month }}</p>
<p><strong>Amount:</strong> {{ $salary->amount }}</p>
<a class="btn btn-primary" href="{{ route('salaries.index') }}">Back</a>
@endsection
