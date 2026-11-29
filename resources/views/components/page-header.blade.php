@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="min-w-0">
        @if(!empty($breadcrumbs))
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500 mb-1.5" aria-label="Breadcrumb">
                @foreach($breadcrumbs as $label => $url)
                    @if(!$loop->last && $url)
                        <a href="{{ $url }}" class="hover:text-brand-700 transition-colors">{{ $label }}</a>
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    @else
                        <span class="font-semibold text-slate-700">{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1 class="text-2xl sm:text-3xl font-extrabold font-heading text-slate-900 tracking-tight">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $subtitle }}</p>
        @endif
    </div>

    @if(isset($actions))
        <div class="flex items-center gap-2.5 flex-wrap shrink-0">
            {{ $actions }}
        </div>
    @endif
</div>
