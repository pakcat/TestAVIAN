@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center px-4 py-3 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-sm transition-all duration-200 group'
            : 'flex items-center px-4 py-3 text-sm font-medium text-slate-600 rounded-lg hover:text-indigo-600 hover:bg-white/60 transition-all duration-200 group';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
