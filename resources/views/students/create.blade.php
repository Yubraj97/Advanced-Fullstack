@extends('layouts.main')

@section('title', 'Add Student')

@section('content')

<div class="mx-auto w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="text-2xl font-bold text-slate-900">Add Student</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Register a new student in the institute.</p>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Student Name" required />

        <div class="grid grid-cols-1 gap-x-4 md:grid-cols-2">
            <x-form-input name="email" label="Email" type="email" required />
            <x-form-input name="phone" label="Phone" required />
        </div>

        <x-form-textarea name="address" label="Address" />

        <x-form-input name="date_of_birth" label="Date of Birth" type="date" />

        <div class="mt-2 flex flex-col gap-3 sm:flex-row">
            <x-button type="submit">Save Student</x-button>
            <x-button variant="secondary" :href="route('students.index')">Back to Student List</x-button>
        </div>
    </form>
</div>

@endsection
