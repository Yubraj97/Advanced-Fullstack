
@extends('layouts.main')

@section('title', 'Course Details')

@section('content')

    <h2>Course Details</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <td>{{ $course->id }}</td>
        </tr>

        <tr>
            <th>Name</th>
            <td>{{ $course->name }}</td>
        </tr>

        <tr>
            <th>Description</th>
            <td>{{ $course->description }}</td>
        </tr>

        <tr>
            <th>Duration</th>
            <td>{{ $course->duration }} Weeks</td>
        </tr>

        <tr>
            <th>Fee</th>
            <td>{{ $course->fee }}</td>
        </tr>

        <tr>
            <th>Difficulty</th>
            <td>{{ $course->difficulty }}</td>
        </tr>

        <tr>
            <th>Status</th>
            <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
        </tr>
    </table>

    <br>

    <a href="{{ route('courses.edit', $course->id) }}">
        Edit Course
    </a>

    <a href="{{ route('courses.index') }}">
        Back to Course List
    </a>

@endsection
