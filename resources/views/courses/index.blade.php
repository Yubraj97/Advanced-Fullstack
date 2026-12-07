
<!DOCTYPE html>
<html>
<head>
    <title>Course List</title>
</head>
<body>

<h1>Course List</h1>

<a href="/courses/create">Add Course</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Duration</th>
        <th>Fee</th>
        <th>Difficulty</th>
        <th>Status</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

    @foreach($courses as $course)
    <tr>
        <td>{{ $course->id }}</td>
        <td>{{ $course->name }}</td>
        <td>{{ $course->description }}</td>
        <td>{{ $course->duration }}</td>
        <td>{{ $course->fee }}</td>
        <td>{{ $course->difficulty }}</td>
        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>

        <td>
            <a href="/courses/{{ $course->id }}/edit">Edit</a>
        </td>

        <td>
            <form action="/courses/{{ $course->id }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit"
                    onclick="return confirm('Are you sure you want to delete this course?')">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

<br>

<a href="/students">Student List</a>

</body>
</html>
