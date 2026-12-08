 @extends('layouts.main')

@section('title', 'Add Student')

@section('content')

    <h2>Add Student</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Student Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone') }}" required>
        <br><br>

        <label>Address:</label>
        <textarea name="address">{{ old('address') }}</textarea>
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        <br><br>

        <button type="submit">Save Student</button>
    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Student List</a>

@endsection