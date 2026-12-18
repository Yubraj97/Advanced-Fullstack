<nav style="padding: 15px; background: #222; color: white; display: flex; gap: 20px; align-items: center;">

    <a href="{{ route('students.index') }}" style="color:white;">
        Students
    </a>

    <a href="{{ route('courses.index') }}" style="color:white;">
        Courses
    </a>

    @auth
        <span style="margin-left: auto;">
            Welcome, {{ auth()->user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                Logout
            </button>
        </form>
    @endauth

</nav>
