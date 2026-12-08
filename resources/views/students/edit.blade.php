@extends('layouts.main')

@section('title', 'Edit Student')

@section('content')

    <h2>Edit Student</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label>
        <input
            type="text"
            name="name"
            value="{{ old('name', $student->name) }}"
            required
        >
        <br><br>

        <label>Email:</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $student->email) }}"
            required
        >
        <br><br>

        <label>Phone:</label>
        <input
            type="text"
            name="phone"
            value="{{ old('phone', $student->phone) }}"
            required
        >
        <br><br>

        <label>Address:</label>
        <textarea name="address">{{ old('address', $student->address) }}</textarea>
        <br><br>

        <label>Date of Birth:</label>
        <input
            type="date"
            name="date_of_birth"
            value="{{ old('date_of_birth', $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}"
        >
        <br><br>

        <button type="submit">Update Student</button>
    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Student List</a>

@endsection