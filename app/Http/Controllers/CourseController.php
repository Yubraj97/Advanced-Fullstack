<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Course List
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = Course::where('user_id', auth()->id())->get();
        }

        return view('courses.index', compact('courses'));
    }

    // Search Courses (JSON) - used by Fetch on the course list page
    public function search(Request $request)
    {
        // Extract the search parameter
        $search = trim((string) $request->query('search', ''));

        // Build the course query
        $query = Course::query();

        // Normal users can only search their own courses,
        // admin users can search all courses
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        // Search for courses whose name contains the search term
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Return the matching courses as JSON
        return response()->json(
            $query->latest()->get()
        );
    }

    // Add Course Form
    public function create()
    {
        return view('courses.create');
    }

    // Save Course
    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active');

        auth()->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Show Single Course
    public function show(Course $course)
    {
        $this->authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    // Edit Course Form
    public function edit(Course $course)
    {
        $this->authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    // Update Course
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        $this->authorize('manage-course', $course);

        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete Course
    public function destroy(Course $course)
    {
        $this->authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
