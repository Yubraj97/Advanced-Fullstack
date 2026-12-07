<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>

    <h1>Add Course</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/courses" method="POST">
        @csrf

        <label>Course Name:</label>
        <input type="text" name="name">
        <br><br>

        <label>Description:</label>
        <textarea name="description"></textarea>
        <br><br>

        <label>Duration (Weeks):</label>
        <input type="number" name="duration">
        <br><br>

        <label>Fee:</label>
        <input type="number" step="0.01" name="fee">
        <br><br>

        <label>Difficulty:</label>
        <select name="difficulty">
            <option value="">Select Difficulty</option>
            <option value="Easy">Easy</option>
            <option value="Medium">Medium</option>
            <option value="Hard">Hard</option>
        </select>
        <br><br>

        <label>Active:</label>
        <input type="checkbox" name="is_active" value="1" checked>
        <br><br>

        <button type="submit">Save Course</button>

    </form>

    <br>
    <a href="/courses">Back to Course List</a>

</body>
</html>