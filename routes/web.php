<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;


// ==================== STUDENT CRUD ====================

// Student List
Route::get('/students', function () {
    $students = Student::all();

    return view('students.index', compact('students'));
});

// Add Student Form
Route::get('/students/create', function () {
    return view('students.create');
});

// Save Student
Route::post('/students', function (Request $request) {

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:students',
        'phone' => 'required',
        'date_of_birth' => 'nullable|date',
    ]);

    Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'date_of_birth' => $request->date_of_birth,
    ]);

    return redirect('/students');
});

// Edit Student Form
Route::get('/students/{id}/edit', function ($id) {
    $student = Student::findOrFail($id);

    return view('students.edit', compact('student'));
});

// Update Student
Route::put('/students/{id}', function (Request $request, $id) {

    $student = Student::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:students,email,' . $id,
        'phone' => 'required',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'date_of_birth' => $request->date_of_birth,
    ]);

    return redirect('/students');
});

// Delete Student
Route::delete('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    $student->delete();

    return redirect('/students');
});


// ==================== COURSE CRUD ====================

// Course List
Route::get('/courses', function () {

    $courses = Course::all();

    return view('courses.index', compact('courses'));
});

// Add Course Form
Route::get('/courses/create', function () {
    return view('courses.create');
});

// Save Course
Route::post('/courses', function (Request $request) {

    $request->validate([
        'name' => 'required',
        'description' => 'nullable',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
    ]);

    Course::create([
        'name' => $request->name,
        'description' => $request->description,
        'duration' => $request->duration,
        'fee' => $request->fee,
        'difficulty' => $request->difficulty,
        'is_active' => $request->has('is_active'),
    ]);

    return redirect('/courses');
});

// Edit Course Form
Route::get('/courses/{id}/edit', function ($id) {

    $course = Course::findOrFail($id);

    return view('courses.edit', compact('course'));
});

// Update Course
Route::put('/courses/{id}', function (Request $request, $id) {

    $request->validate([
        'name' => 'required',
        'description' => 'nullable',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
    ]);

    $course = Course::findOrFail($id);

    $course->update([
        'name' => $request->name,
        'description' => $request->description,
        'duration' => $request->duration,
        'fee' => $request->fee,
        'difficulty' => $request->difficulty,
        'is_active' => $request->has('is_active'),
    ]);

    return redirect('/courses');
});

// Delete Course
Route::delete('/courses/{id}', function ($id) {

    $course = Course::findOrFail($id);

    $course->delete();

    return redirect('/courses');
});
