@props([
    'title',
    'value',
    'icon' => null,
    'change' => null,
    'changeType' => 'positive', // positive, negative, neutral
    'subtitle' => null,
])

<div class="bg-white p-4 sm:p-5 rounded-lg border border-slate-200 hover:border-slate-300 transition-colors flex flex-col justify-between min-w-0">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-medium text-slate-500 truncate">{{ $title }}</p>
            <h3 class="text-2xl font-semibold font-heading text-slate-900 mt-1.5 tracking-tight tabular-nums">{{ $value }}</h3>
        </div>
        @if($icon)
            <div class="w-8 h-8 rounded-md bg-slate-50 text-slate-600 flex items-center justify-center border border-slate-200/80 shrink-0" aria-hidden="true">
                {!! $icon !!}
            </div>
        @endif
    </div>

    @if($change || $subtitle)
        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center text-xs gap-1.5 min-w-0">
            @if($change)
                <span class="font-medium shrink-0 {{ $changeType === 'positive' ? 'text-emerald-700' : ($changeType === 'negative' ? 'text-rose-600' : 'text-slate-600') }}">
                    {{ $change }}
                </span>
            @endif
            @if($subtitle)
                <span class="text-slate-500 truncate">{{ $subtitle }}</span>
            @endif
        </div>
    @endif
</div>
