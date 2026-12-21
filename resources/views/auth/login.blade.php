<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md py-4 sm:py-10">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
            <div class="mb-6 text-center">
                <span class="mx-auto mb-3 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-violet-500 text-2xl shadow">🎓</span>
                <h1 class="text-2xl font-bold text-slate-900">Welcome back</h1>
                <p class="mt-1 text-sm text-slate-500">Login to manage students and courses.</p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <x-form-input name="email" label="Email" type="email" required />
                <x-form-input name="password" label="Password" type="password" required />

                <x-button type="submit" class="mt-1 w-full sm:w-full">Login</x-button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-800 hover:underline">Register Here</a>
            </p>
        </div>
    </div>
</x-layouts.app>
