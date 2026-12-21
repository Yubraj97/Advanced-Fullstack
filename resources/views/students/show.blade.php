@extends('layouts.main')

@section('title', 'Student Details')

@section('content')

<div class="mx-auto w-full max-w-3xl">
    <h1 class="mb-6 text-2xl font-bold text-slate-900 sm:text-3xl">Student Details</h1>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-6 flex items-center gap-4 border-b border-slate-100 pb-5">
            <span class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-sky-400 to-violet-500 text-xl font-bold text-white shadow">
                {{ strtoupper(substr($student->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Student #{{ $student->id }}</p>
                <h2 class="truncate text-xl font-bold text-slate-900 sm:text-2xl">{{ $student->name }}</h2>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <dt class="text-sm text-slate-500">Email</dt>
                <dd class="mt-1 break-words font-semibold text-slate-900">{{ $student->email }}</dd>
            </div>

            <div>
                <dt class="text-sm text-slate-500">Phone</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->phone }}</dd>
            </div>

            <div>
                <dt class="text-sm text-slate-500">Date of Birth</dt>
                <dd class="mt-1 font-semibold text-slate-900">
                    {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : '—' }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-slate-500">Student ID</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->id }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm text-slate-500">Address</dt>
                <dd class="mt-1 text-slate-900">{{ $student->address ?: '—' }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <x-button :href="route('students.edit', $student->id)">Edit Student</x-button>
            <x-button variant="secondary" :href="route('students.index')">Back to Student List</x-button>
        </div>
    </div>
</div>

@endsection
