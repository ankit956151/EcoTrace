@props([
    'status' => 'pending',
    'label' => null,
])

@php
    $normalized = strtolower(str_replace([' ', '-'], '_', $status));

    $colorMap = [
        'submitted' => 'bg-amber-50 text-amber-800 border-amber-200',
        'under_review' => 'bg-amber-50 text-amber-800 border-amber-200',
        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
        'assigned' => 'bg-blue-50 text-blue-800 border-blue-200',
        'offered' => 'bg-purple-50 text-purple-800 border-purple-200',
        'accepted' => 'bg-sky-50 text-sky-800 border-sky-200',
        'scheduled' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
        'in_transit' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
        'collected' => 'bg-teal-50 text-teal-800 border-teal-200',
        'received' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'processing' => 'bg-blue-50 text-blue-800 border-blue-200',
        'completed' => 'bg-emerald-100 text-emerald-900 border-emerald-300 font-bold',
        'verified' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'active' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'cancelled' => 'bg-slate-100 text-slate-700 border-slate-300',
        'rejected' => 'bg-rose-50 text-rose-800 border-rose-200',
        'hazardous' => 'bg-rose-50 text-rose-800 border-rose-200',
    ];

    $classes = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border ' . ($colorMap[$normalized] ?? 'bg-slate-100 text-slate-700 border-slate-200');
    $displayLabel = $label ?? ucwords(str_replace('_', ' ', $status));
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-current opacity-70"></span>
    {{ $displayLabel }}
</span>
