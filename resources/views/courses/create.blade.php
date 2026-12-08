@extends('layouts.main')

@section('title', 'Add Course')

@section('content')

<h2>Add New Course</h2>

@if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <label>Course Name:</label><br>
    <input type="text" name="name" value="{{ old('name') }}" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description">{{ old('description') }}</textarea>
    <br><br>

    <label>Duration (Weeks):</label><br>
    <input type="number" name="duration" min="1" value="{{ old('duration') }}" required>
    <br><br>

    <label>Fee:</label><br>
    <input type="number" name="fee" min="0" step="0.01" value="{{ old('fee') }}" required>
    <br><br>

    <label>Difficulty:</label><br>
    <select name="difficulty" required>
        <option value="">Select Difficulty</option>
        <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
        <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
    </select>
    <br><br>

    <label>
        <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
        Active
    </label>
    <br><br>

    <button type="submit">Save Course</button>
</form>

<br>
<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection