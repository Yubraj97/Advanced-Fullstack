<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>

<h1>Add New Course</h1>

<form action="/courses" method="POST">

    @csrf

    <label>Course Name:</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea>
    <br><br>

    <label>Duration (Weeks):</label><br>
    <input type="number" name="duration" min="1" required>
    <br><br>

    <label>Fee:</label><br>
    <input type="number" name="fee" min="0" step="0.01" required>
    <br><br>

    <label>Difficulty:</label><br>
    <select name="difficulty" required>
        <option value="">Select Difficulty</option>
        <option value="Easy">Easy</option>
        <option value="Medium">Medium</option>
        <option value="Hard">Hard</option>
    </select>
    <br><br>

    <label>
        <input type="checkbox" name="is_active" value="1">
        Active
    </label>
    <br><br>

    <button type="submit">Save Course</button>

</form>

<br>
<a href="/courses">Back to Courses</a>

</body>
</html>