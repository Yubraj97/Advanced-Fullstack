@extends('layouts.main')

@section('title', 'Student List')

@section('content')

    <h2>Student List</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('students.create') }}">Add Student</a>

    <br><br>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
    >

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <br>

    <div id="student-pagination">
        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
        >
            Next
        </button>
    </div>

    <br>

    <a href="{{ route('courses.index') }}">Course List</a>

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

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showStudentMessage(message) {
        studentTableBody.innerHTML = `
            <tr>
                <td colspan="7">${escapeHtml(message)}</td>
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
            showStudentMessage('Something went wrong while loading students. Please try again.');
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="7">No students found.</td>
                </tr>
            `;
        }

        let studentTableRows = '';

        data.students.forEach(student => {
            studentTableRows += `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>${escapeHtml(student.address)}</td>
                    <td>${escapeHtml(student.date_of_birth ? String(student.date_of_birth).substring(0, 10) : '')}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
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
        pageLabel.textContent = `Page ${currentStudentPage}`;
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
