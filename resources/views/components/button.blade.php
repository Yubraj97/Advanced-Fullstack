@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'submit',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-lg font-semibold cursor-pointer transition focus:outline-none focus:ring-2 focus:ring-offset-2';

    $sizes = [
        'md' => 'w-full px-4 py-2.5 text-sm sm:w-auto',
        'sm' => 'px-3 py-1.5 text-xs whitespace-nowrap',
    ];

    $variants = [
        'primary' => 'bg-blue-600 text-white shadow-sm hover:bg-blue-700 focus:ring-blue-500',
        'secondary' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-400',
        'danger' => 'border border-red-200 bg-white text-red-600 hover:bg-red-50 focus:ring-red-500',
        'inverse' => 'bg-white text-blue-700 shadow-sm hover:bg-blue-50 focus:ring-white',
    ];

    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
