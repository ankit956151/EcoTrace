@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-medium rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-offset-1 disabled:opacity-50 disabled:pointer-events-none';

    $variants = [
        'primary' => 'bg-brand-700 text-white hover:bg-brand-800 focus:ring-brand-700 shadow-sm shadow-brand-700/20',
        'accent' => 'bg-brand-500 text-slate-950 font-semibold hover:bg-brand-400 focus:ring-brand-500 shadow-sm',
        'secondary' => 'bg-slate-100 text-slate-700 hover:bg-slate-200 focus:ring-slate-400 border border-slate-200',
        'outline' => 'bg-transparent border border-slate-300 text-slate-700 hover:bg-slate-50 focus:ring-slate-400',
        'outline-brand' => 'bg-transparent border border-brand-700 text-brand-700 hover:bg-brand-50 focus:ring-brand-700',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-700 focus:ring-rose-600 shadow-sm',
        'ghost' => 'bg-transparent text-slate-600 hover:bg-slate-100 hover:text-slate-900',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base font-semibold',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
