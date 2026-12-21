@props(['title', 'description' => null])

<div class="mb-6 flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 p-6 text-white shadow-md md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1 max-w-xl text-sm text-blue-100 sm:text-base">{{ $description }}</p>
        @endif
    </div>

    @if (isset($actions) && ! $actions->isEmpty())
        <div class="flex flex-col gap-2 sm:flex-row">{{ $actions }}</div>
    @endif
</div>
