@extends('layouts.main')

@section('title', 'Edit Course')

@section('content')

<div class="mx-auto w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="text-2xl font-bold text-slate-900">Edit Course</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Update the details of <span class="font-semibold text-slate-700">{{ $course->name }}</span>.</p>

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')

        <x-form-input name="name" label="Course Name" :value="$course->name" required />

        <x-form-textarea name="description" label="Description" :value="$course->description" />

        <div class="grid grid-cols-1 gap-x-4 md:grid-cols-2">
            <x-form-input name="duration" label="Duration (Weeks)" type="number" min="1" :value="$course->duration" required />
            <x-form-input name="fee" label="Fee" type="number" min="0" step="0.01" :value="$course->fee" required />
        </div>

        <x-form-select name="difficulty" label="Difficulty"
                       :options="['Easy', 'Medium', 'Hard']" :value="$course->difficulty" required />

        <label class="mb-6 flex items-center gap-2 text-sm font-medium text-slate-700">
            <input type="checkbox" name="is_active" value="1"
                   {{ (session()->hasOldInput() ? old('is_active') : $course->is_active) ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            Active
        </label>

        <div class="flex flex-col gap-3 sm:flex-row">
            <x-button type="submit">Update Course</x-button>
            <x-button variant="secondary" href="/courses">Back to Course List</x-button>
        </div>
    </form>
</div>

@endsection
