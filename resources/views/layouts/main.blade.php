{{-- Thin wrapper: old @extends('layouts.main') views render inside the Tailwind layout component --}}
<x-layouts.app :title="trim($__env->yieldContent('title', 'Training Institute'))">
    @yield('content')
</x-layouts.app>
