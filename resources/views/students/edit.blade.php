<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

    <h1>Edit Student</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/students/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name" value="{{ $student->name }}">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $student->email }}">
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ $student->phone }}">
        <br><br>

        <label>Address:</label>
        <textarea name="address">{{ $student->address }}</textarea>
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth" value="{{ $student->date_of_birth }}">
        <br><br>

        <button type="submit">Update Student</button>
    </form>

    <a href="/students">Back to Student List</a>

</body>
</html>