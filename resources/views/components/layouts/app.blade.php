@props(['title' => 'Training Institute'])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | EduTrack</title>

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 font-sans text-slate-800 antialiased">

    <x-navbar />

    <main class="flex-1 w-full mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-alert />

        {{ $slot }}
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
