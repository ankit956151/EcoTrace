@props([
    'id',
    'title' => null,
    'size' => 'md', // sm, md, lg, xl
])

@php
    $sizes = [
        'sm' => 'max-w-md',
        'md' => 'max-w-xl',
        'lg' => 'max-w-3xl',
        'xl' => 'max-w-5xl',
    ];
@endphp

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity">
    <div class="relative w-full {{ $sizes[$size] ?? $sizes['md'] }} bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden transform transition-all">
        @if($title)
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                <h3 class="text-base font-bold text-slate-800">{{ $title }}</h3>
                <button type="button" onclick="EcoTrace.closeModal('{{ $id }}')" class="p-2.5 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200 transition" aria-label="Close dialog">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        <div class="p-6 max-h-[85vh] overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>
