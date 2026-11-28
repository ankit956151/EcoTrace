@props([
    'title',
    'value',
    'icon' => null,
    'change' => null,
    'changeType' => 'positive', // positive, negative, neutral
    'subtitle' => null,
])

<div class="bg-white p-5 rounded-xl border border-slate-200/90 shadow-sm hover:shadow transition-shadow">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $title }}</p>
            <h3 class="text-2xl font-bold text-slate-900 mt-1 tracking-tight">{{ $value }}</h3>
        </div>
        @if($icon)
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-brand-700 flex items-center justify-center border border-emerald-100 flex-shrink-0">
                {!! $icon !!}
            </div>
        @endif
    </div>

    @if($change || $subtitle)
        <div class="mt-3 flex items-center text-xs space-x-1.5 pt-2 border-t border-slate-100">
            @if($change)
                <span class="font-semibold {{ $changeType === 'positive' ? 'text-emerald-700' : ($changeType === 'negative' ? 'text-rose-600' : 'text-slate-600') }}">
                    {{ $change }}
                </span>
            @endif
            @if($subtitle)
                <span class="text-slate-500">{{ $subtitle }}</span>
            @endif
        </div>
    @endif
</div>
