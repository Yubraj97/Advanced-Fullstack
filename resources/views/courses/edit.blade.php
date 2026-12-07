
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

<h1>Edit Course</h1>

<form action="/courses/{{ $course->id }}" method="POST">

    @csrf
    @method('PUT')

    <label>Course Name:</label><br>
    <input type="text" name="name" value="{{ $course->name }}" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description">{{ $course->description }}</textarea>
    <br><br>

    <label>Duration (Weeks):</label><br>
    <input type="number" name="duration" value="{{ $course->duration }}" min="1" required>
    <br><br>

    <label>Fee:</label><br>
    <input type="number" name="fee" value="{{ $course->fee }}" min="0" step="0.01" required>
    <br><br>

    <label>Difficulty:</label><br>
    <select name="difficulty" required>
        <option value="Easy" {{ $course->difficulty == 'Easy' ? 'selected' : '' }}>Easy</option>
        <option value="Medium" {{ $course->difficulty == 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Hard" {{ $course->difficulty == 'Hard' ? 'selected' : '' }}>Hard</option>
    </select>
    <br><br>

    <label>
        <input type="checkbox" name="is_active" value="1"
            {{ $course->is_active ? 'checked' : '' }}>
        Active
    </label>

    <br><br>

    <button type="submit">Update Course</button>

</form>

<br>

<a href="/courses">Back to Course List</a>

</body>
</html>
