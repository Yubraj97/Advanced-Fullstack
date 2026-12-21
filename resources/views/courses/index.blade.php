@extends('layouts.main')

@section('title', 'Course List')

@section('content')

    <x-page-header title="Courses" description="Browse, search and manage every course offered by the institute.">
        <x-slot:actions>
            <x-button variant="inverse" :href="route('courses.create')">+ Add Course</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Search --}}
        <div class="border-b border-slate-100 p-4 sm:p-5">
            <label for="course-search" class="mb-1.5 block text-sm font-medium text-slate-700">Search Courses</label>
            <div class="relative sm:max-w-md">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">🔍</span>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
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
                        <th class="px-4 py-3 font-semibold">Description</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-slate-100">
                    @forelse($courses as $course)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">{{ $course->name }}</td>
                            <td class="max-w-xs truncate px-4 py-3 text-slate-600">{{ $course->description }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} Weeks</td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-900">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                                    {{ $course->difficulty === 'Easy' ? 'bg-emerald-100 text-emerald-700' : ($course->difficulty === 'Medium' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $course->difficulty }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                    <x-button size="sm" variant="secondary" :href="route('courses.show', $course->id)">View</x-button>
                                    <x-button size="sm" variant="secondary" :href="route('courses.edit', $course->id)">Edit</x-button>

                                    <form action="{{ route('courses.destroy', $course->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this course?')">
                                        @csrf
                                        @method('DELETE')

                                        <x-button size="sm" variant="danger" type="submit">Delete</x-button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        <x-button variant="secondary" :href="route('students.index')">Go to Student List</x-button>
    </div>

@endsection

@push('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    // Tailwind class strings reused by the JavaScript-built rows
    const btnSm = 'inline-flex items-center justify-center gap-2 rounded-lg px-3 py-1.5 text-xs font-semibold whitespace-nowrap cursor-pointer transition focus:outline-none focus:ring-2 focus:ring-offset-2';
    const btnSecondary = btnSm + ' border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-400';
    const btnDanger = btnSm + ' border border-red-200 bg-white text-red-600 hover:bg-red-50 focus:ring-red-500';

    const difficultyBadge = {
        Easy: 'bg-emerald-100 text-emerald-700',
        Medium: 'bg-amber-100 text-amber-700',
        Hard: 'bg-rose-100 text-rose-700',
    };

    // Escape text so course data can't inject HTML
    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showMessageRow(message, isError = false) {
        courseResults.innerHTML = `
            <tr>
                <td colspan="8" class="px-4 py-10 text-center ${isError ? 'text-red-600' : 'text-slate-500'}">${escapeHtml(message)}</td>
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
            showMessageRow('Something went wrong while searching courses. Please try again.', true);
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

        const fee = Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const badge = difficultyBadge[course.difficulty] ?? 'bg-slate-100 text-slate-600';
        const statusBadge = course.is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600';

        return `
            <tr class="transition hover:bg-slate-50">
                <td class="px-4 py-3 text-slate-500">${escapeHtml(course.id)}</td>
                <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">${escapeHtml(course.name)}</td>
                <td class="max-w-xs truncate px-4 py-3 text-slate-600">${escapeHtml(course.description)}</td>
                <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.duration)} Weeks</td>
                <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-900">Rs. ${fee}</td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ${badge}">${escapeHtml(course.difficulty)}</span>
                </td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ${statusBadge}">${course.is_active ? 'Active' : 'Inactive'}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2 whitespace-nowrap">
                        <a href="/courses/${course.id}" class="${btnSecondary}">View</a>
                        <a href="/courses/${course.id}/edit" class="${btnSecondary}">Edit</a>
                        <form action="/courses/${course.id}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="${btnDanger}">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `;
    }
</script>
@endpush
