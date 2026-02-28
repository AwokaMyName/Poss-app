@props(['active'])

@php
// improved link styles with background, padding and icon support
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 rounded-md bg-gray-200 dark:bg-gray-700 text-sm font-medium leading-5 text-[color:var(--text)] focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-3 py-2 rounded-md text-sm font-medium leading-5 text-[color:var(--muted)] hover:text-[color:var(--text)] hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{-- icon can be placed inside slot before text --}}
    {{ $slot }}
</a>
