@extends('layouts.main')

@section('title', 'Student List')

@section('content')

    <x-page-header title="Students" description="Search through your students and manage their records page by page.">
        <x-slot:actions>
            <x-button variant="inverse" :href="route('students.create')">+ Add Student</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Search --}}
        <div class="border-b border-slate-100 p-4 sm:p-5">
            <label for="student-search" class="mb-1.5 block text-sm font-medium text-slate-700">Search Students</label>
            <div class="relative sm:max-w-md">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">🔍</span>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="block w-full rounded-md border border-gray-300 bg-white py-2 pl-10 pr-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
            </div>
        </div>

        {{-- Table (scrolls horizontally on small screens) --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Address</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Date of Birth</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-slate-100">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-slate-100 p-4 sm:justify-center sm:gap-6">
            <button
                type="button"
                id="student-previous"
                disabled
                class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-white"
            >
                &larr; Previous
            </button>

            <span id="student-page" class="rounded-full bg-blue-50 px-4 py-1.5 text-sm font-semibold text-blue-700">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-blue-600"
            >
                Next &rarr;
            </button>
        </div>
    </div>

    <div class="mt-6">
        <x-button variant="secondary" :href="route('courses.index')">Go to Course List</x-button>
    </div>

@endsection

@push('scripts')
<script>
    const studentTableBody = document.querySelector('#student-table-body');
    const studentSearchInput = document.querySelector('#student-search');

    // Pagination state
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    // Tailwind class strings reused by the JavaScript-built rows
    const btnSm = 'inline-flex items-center justify-center gap-2 rounded-lg px-3 py-1.5 text-xs font-semibold whitespace-nowrap cursor-pointer transition focus:outline-none focus:ring-2 focus:ring-offset-2';
    const btnSecondary = btnSm + ' border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-400';
    const btnDanger = btnSm + ' border border-red-200 bg-white text-red-600 hover:bg-red-50 focus:ring-red-500';

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showStudentMessage(message, isError = false) {
        studentTableBody.innerHTML = `
            <tr>
                <td colspan="7" class="px-4 py-10 text-center ${isError ? 'text-red-600' : 'text-slate-500'}">${escapeHtml(message)}</td>
            </tr>
        `;
    }

    async function loadStudents(page = 1) {
        // Get the current search value
        const search = studentSearchInput.value.trim();

        // Abort the previous request
        if (studentController) {
            studentController.abort();
        }

        // Create a new AbortController
        studentController = new AbortController();

        // Build the URL containing search and page
        const params = new URLSearchParams({ page: page });
        if (search !== '') {
            params.set('search', search);
        }

        const url = `{{ route('students.data') }}?${params.toString()}`;

        try {
            // Send the Fetch request
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: studentController.signal
            });

            // Check whether the response was successful
            if (!response.ok) {
                throw new Error(`Server error (${response.status})`);
            }

            // Convert the response to JSON
            const data = await response.json();

            // Render the students
            studentTableBody.innerHTML = renderStudents(data);

            // Update the pagination state variables
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            // Update the pagination controls
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            // Cancelled requests are ignored
            if (error.name === 'AbortError') {
                return;
            }

            // Genuine request error
            console.error(error);
            showStudentMessage('Something went wrong while loading students. Please try again.', true);
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-slate-500">No students found.</td>
                </tr>
            `;
        }

        let studentTableRows = '';

        data.students.forEach(student => {
            const initial = escapeHtml(String(student.name ?? '?').charAt(0).toUpperCase());

            studentTableRows += `
                <tr class="transition hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-500">${escapeHtml(student.id)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-sky-400 to-violet-500 text-sm font-bold text-white">${initial}</span>
                            <span class="font-semibold text-slate-900">${escapeHtml(student.name)}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                    <td class="max-w-[12rem] truncate px-4 py-3 text-slate-600">${escapeHtml(student.address)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.date_of_birth ? String(student.date_of_birth).substring(0, 10) : '')}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 whitespace-nowrap">
                            <a href="/students/${student.id}" class="${btnSecondary}">View</a>
                            <a href="/students/${student.id}/edit" class="${btnSecondary}">Edit</a>
                            <form action="/students/${student.id}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="${btnDanger}">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        // Disable Previous on the first page
        previousButton.disabled = currentStudentPage === 1;

        // Disable Next on the last page
        nextButton.disabled = currentStudentPage >= lastStudentPage;

        // Display the current page
        pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
    }

    // Initial page load
    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    // Next button
    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    // Previous button
    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Debounced search (always starts from page 1)
    studentSearchInput.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(function () {
            loadStudents(1);
        }, 400);
    });
</script>
@endpush
