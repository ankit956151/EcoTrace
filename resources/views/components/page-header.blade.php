@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        @if(!empty($breadcrumbs))
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500 mb-1.5" aria-label="Breadcrumb">
                @foreach($breadcrumbs as $label => $url)
                    @if(!$loop->last && $url)
                        <a href="{{ $url }}" class="hover:text-emerald-700 transition">{{ $label }}</a>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    @else
                        <span class="font-semibold text-slate-700">{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-xs md:text-sm text-slate-500 mt-0.5">{{ $subtitle }}</p>
        @endif
    </div>

    @if(isset($actions))
        <div class="flex items-center space-x-2.5 flex-wrap">
            {{ $actions }}
        </div>
    @endif
</div>
