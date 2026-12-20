<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Student List
    // Only returns the page. Students are loaded with Fetch (see data()).
    public function index()
    {
        return view('students.index');
    }

    // Student data (JSON): search + pagination
    public function data(Request $request)
    {
        $perPage = 10;

        // Get the search term from the request
        $search = trim((string) $request->query('search', ''));

        // Get the requested page (minimum 1)
        $page = max(1, (int) $request->query('page', 1));

        // Create a Student query
        $query = Student::query();

        // Apply the search condition if a search term exists
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Total records (needed to calculate the last page)
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Apply pagination using take() and skip()
        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return the students and pagination information as JSON
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // Add Student Form
    public function create()
    {
        return view('students.create');
    }

    // Save Student
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    // Show Single Student
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Edit Student Form
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update Student
    public function update(
        UpdateStudentRequest $request,
        Student $student
    ) {
        $student->update($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete Student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
