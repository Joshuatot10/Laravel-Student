@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Student Details</h1>

        <p><strong>Name:</strong> {{ $student->name }}</p>
        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Department:</strong> {{ $student->department }}</p>
        <p><strong>Date of Birth:</strong> {{ $student->date_of_birth }}</p>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
