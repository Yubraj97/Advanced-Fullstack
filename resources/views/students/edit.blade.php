@extends('layouts.main')

@section('title', 'Edit Student')

@section('content')

<div class="mx-auto w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="text-2xl font-bold text-slate-900">Edit Student</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Update the details of <span class="font-semibold text-slate-700">{{ $student->name }}</span>.</p>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <x-form-input name="name" label="Name" :value="$student->name" required />

        <div class="grid grid-cols-1 gap-x-4 md:grid-cols-2">
            <x-form-input name="email" label="Email" type="email" :value="$student->email" required />
            <x-form-input name="phone" label="Phone" :value="$student->phone" required />
        </div>

        <x-form-textarea name="address" label="Address" :value="$student->address" />

        <x-form-input name="date_of_birth" label="Date of Birth" type="date"
                      :value="$student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : ''" />

        <div class="mt-2 flex flex-col gap-3 sm:flex-row">
            <x-button type="submit">Update Student</x-button>
            <x-button variant="secondary" :href="route('students.index')">Back to Student List</x-button>
        </div>
    </form>
</div>

@endsection
