@props([
    'title',
    'value',
    'icon' => null,
    'change' => null,
    'changeType' => 'positive', // positive, negative, neutral
    'subtitle' => null,
])

<div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-emerald-200 hover:shadow-sm transition-all flex flex-col justify-between min-w-0">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 truncate">{{ $title }}</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold font-heading text-slate-900 mt-1.5 tracking-tight tabular-nums">{{ $value }}</h3>
        </div>
        @if($icon)
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-brand-700 flex items-center justify-center border border-emerald-100 shrink-0" aria-hidden="true">
                {!! $icon !!}
            </div>
        @endif
    </div>

    @if($change || $subtitle)
        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center text-xs gap-1.5 min-w-0">
            @if($change)
                <span class="font-semibold shrink-0 {{ $changeType === 'positive' ? 'text-emerald-700' : ($changeType === 'negative' ? 'text-rose-600' : 'text-slate-600') }}">
                    {{ $change }}
                </span>
            @endif
            @if($subtitle)
                <span class="text-slate-500 truncate">{{ $subtitle }}</span>
            @endif
        </div>
    @endif
</div>
