@php
    $linkBase = 'rounded-lg px-3 py-2 text-sm font-medium transition';
    $linkActive = 'bg-white/15 text-white ring-1 ring-white/20';
    $linkIdle = 'text-slate-300 hover:bg-white/10 hover:text-white';
@endphp

<nav class="border-b border-white/10 bg-slate-900 text-white shadow-lg">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">

        {{-- Brand --}}
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-violet-500 text-xl shadow-md">🎓</span>
            <span class="leading-tight">
                <span class="block bg-gradient-to-r from-sky-300 to-violet-300 bg-clip-text text-lg font-extrabold tracking-tight text-transparent">EduTrack</span>
                <span class="block text-xs text-slate-400">Training Institute Manager</span>
            </span>
        </a>

        <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-4">

            {{-- Links --}}
            <div class="flex flex-wrap items-center gap-1">
                @auth
                    <a href="{{ route('students.index') }}"
                       class="{{ $linkBase }} {{ request()->routeIs('students.*') ? $linkActive : $linkIdle }}">
                        Students
                    </a>

                    <a href="{{ route('courses.index') }}"
                       class="{{ $linkBase }} {{ request()->routeIs('courses.*') ? $linkActive : $linkIdle }}">
                        Courses
                    </a>
                @endauth

                @guest
                    <a href="{{ route('login') }}"
                       class="{{ $linkBase }} {{ request()->routeIs('login') ? $linkActive : $linkIdle }}">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="{{ $linkBase }} {{ request()->routeIs('register') ? $linkActive : $linkIdle }}">
                        Register
                    </a>
                @endguest
            </div>

            @auth
                <div class="flex items-center justify-between gap-3 border-t border-white/10 pt-3 md:justify-end md:border-l md:border-t-0 md:pl-4 md:pt-0">
                    <span class="flex items-center gap-2 text-sm text-slate-300">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-sky-400 to-violet-500 text-sm font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="max-w-[10rem] truncate">Welcome, {{ auth()->user()->name }}</span>
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="cursor-pointer rounded-lg border border-white/20 px-3 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>
