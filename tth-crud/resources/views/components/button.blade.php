@props(['variant' => 'primary', 'type' => 'submit'])

@php
    $baseStyles = 'inline-flex items-center justify-center px-6 py-3 border text-sm font-semibold rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed';
    
    $variants = [
        'primary' => 'border-transparent text-white bg-indigo-600 hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 focus:ring-indigo-500',
        'secondary' => 'border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 focus:ring-slate-500',
        'danger' => 'border-transparent text-white bg-rose-600 hover:bg-rose-700 hover:shadow-lg hover:shadow-rose-500/30 focus:ring-rose-500',
    ];

    $classes = $baseStyles . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
