@props(['type' => 'submit', 'color' => 'indigo'])

@php
    $colors = [
        'indigo' => 'bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500 text-white',
        'red'    => 'bg-red-600 hover:bg-red-700 focus:ring-red-500 text-white',
        'gray'   => 'bg-gray-500 hover:bg-gray-600 focus:ring-gray-500 text-white',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex justify-center rounded-md border border-transparent px-4 py-2 text-sm font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 ' . ($colors[$color] ?? $colors['indigo'])]) }}>
    {{ $slot }}
</button>