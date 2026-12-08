
@extends('layouts.main')

@section('title', 'Student Details')

@section('content')

    <h2>Student Details</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <td>{{ $student->id }}</td>
        </tr>

        <tr>
            <th>Name</th>
            <td>{{ $student->name }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $student->email }}</td>
        </tr>

        <tr>
            <th>Phone</th>
            <td>{{ $student->phone }}</td>
        </tr>

        <tr>
            <th>Address</th>
            <td>{{ $student->address }}</td>
        </tr>

        <tr>
            <th>Date of Birth</th>
            <td>{{ $student->date_of_birth }}</td>
        </tr>
    </table>

    <br>

    <a href="{{ route('students.edit', $student->id) }}">
        Edit Student
    </a>

    <a href="{{ route('students.index') }}">
        Back to Student List
    </a>

@endsection
