
@extends('layouts.main')

@section('title', 'Course List')

@section('content')

    <h2>Course List</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('courses.create') }}">Add Course</a>

    <br><br>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->duration }} Weeks</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>

                    <td>
                        <a href="{{ route('courses.edit', $course->id) }}">
                            Edit
                        </a>
                    </td>

                    <td>
                        <form action="{{ route('courses.destroy', $course->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <a href="{{ route('students.index') }}">Student List</a>

@endsection

@push('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    // Escape text so course data can't inject HTML
    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showMessageRow(message) {
        courseResults.innerHTML = `
            <tr>
                <td colspan="9">${escapeHtml(message)}</td>
            </tr>
        `;
    }

    async function searchCourses(search) {
        // Abort the previous request (if it is still running)
        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController();

        // Build URLSearchParams with the search term
        const params = new URLSearchParams({ search: search });

        try {
            // Send a fetch request to the /courses/search route
            const response = await fetch(`{{ route('courses.search') }}?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: courseController.signal
            });

            // Handle server error responses
            if (!response.ok) {
                throw new Error(`Server error (${response.status})`);
            }

            const courses = await response.json();

            // Update the table with the returned data
            if (courses.length === 0) {
                showMessageRow('No courses found.');
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            // A cancelled request is not an error
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            showMessageRow('Something went wrong while searching courses. Please try again.');
        }
    }

    // Debounced search
    searchInput.addEventListener('input', function () {
        // Clear a previous timeout
        clearTimeout(searchTimeout);

        // Create a new timeout
        const value = this.value;
        searchTimeout = setTimeout(function () {
            searchCourses(value);
        }, 400);
    });

    function buildTableRow(course) {
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        return `
            <tr>
                <td>${escapeHtml(course.id)}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.description)}</td>
                <td>${escapeHtml(course.duration)} Weeks</td>
                <td>${escapeHtml(course.fee)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                <td>
                    <a href="/courses/${course.id}/edit">Edit</a>
                </td>
                <td>
                    <form action="/courses/${course.id}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this course?')">
                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>
@endpush
