@extends('layouts.main')

@section('title', 'Course Details')

@section('content')

<div class="mx-auto w-full max-w-3xl">
    <h1 class="mb-6 text-2xl font-bold text-slate-900 sm:text-3xl">Course Details</h1>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-6 flex flex-col gap-2 border-b border-slate-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Course #{{ $course->id }}</p>
                <h2 class="text-xl font-bold text-slate-900 sm:text-2xl">{{ $course->name }}</h2>
            </div>
            <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <dt class="text-sm text-slate-500">Description</dt>
                <dd class="mt-1 text-slate-900">{{ $course->description ?: '—' }}</dd>
            </div>

            <div>
                <dt class="text-sm text-slate-500">Duration</dt>
                <dd class="mt-1 text-lg font-semibold text-slate-900">{{ $course->duration }} Weeks</dd>
            </div>

            <div>
                <dt class="text-sm text-slate-500">Fee</dt>
                <dd class="mt-1 text-lg font-semibold text-slate-900">Rs. {{ number_format($course->fee, 2) }}</dd>
            </div>

            <div>
                <dt class="text-sm text-slate-500">Difficulty</dt>
                <dd class="mt-1">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                        {{ $course->difficulty === 'Easy' ? 'bg-emerald-100 text-emerald-700' : ($course->difficulty === 'Medium' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                        {{ $course->difficulty }}
                    </span>
                </dd>
            </div>

            <div>
                <dt class="text-sm text-slate-500">Course ID</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->id }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <x-button :href="route('courses.edit', $course->id)">Edit Course</x-button>
            <x-button variant="secondary" :href="route('courses.index')">Back to Course List</x-button>
        </div>
    </div>
</div>

@endsection
