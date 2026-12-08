<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;

class CourseController extends Controller
{
    // Course List
    public function index()
    {
        $courses = Course::all();

        return view('courses.index', compact('courses'));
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

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Show Single Course
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // Edit Course Form
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // Update Course
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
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
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
