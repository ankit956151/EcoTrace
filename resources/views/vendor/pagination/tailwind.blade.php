@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" data-ajax-pagination class="flex flex-col sm:flex-row items-center justify-between gap-4 py-3 px-2">
        <div class="text-xs text-slate-500 font-medium order-2 sm:order-1 text-center sm:text-left">
            Showing
            <span class="font-bold text-slate-800 tabular-nums">{{ $paginator->firstItem() ?? 0 }}</span>
            to
            <span class="font-bold text-slate-800 tabular-nums">{{ $paginator->lastItem() ?? 0 }}</span>
            of
            <span class="font-bold text-slate-800 tabular-nums">{{ $paginator->total() }}</span>
            entries
        </div>

        <div class="inline-flex items-center gap-1.5 order-1 sm:order-2 select-none">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Previous page" class="inline-flex items-center justify-center px-3 py-1.5 min-h-[38px] text-xs font-semibold rounded-lg border border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    <span>Prev</span>
                </span>
            @else
                <a data-ajax-page href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page" class="inline-flex items-center justify-center px-3 py-1.5 min-h-[38px] text-xs font-semibold rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 hover:text-slate-900 hover:border-slate-400 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    <span>Prev</span>
                </a>
            @endif

            {{-- Numbered Pagination Elements (1, 2, 3 ... 9) --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="inline-flex items-center justify-center w-9 h-9 text-xs font-bold text-slate-400" aria-hidden="true">&hellip;</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center min-w-[38px] h-[38px] px-2 rounded-lg bg-brand-700 text-white text-xs font-bold tabular-nums shadow-sm shadow-brand-700/20 ring-1 ring-brand-800/20">
                                {{ $page }}
                            </span>
                        @else
                            <a data-ajax-page href="{{ $url }}" aria-label="Go to page {{ $page }}" class="inline-flex items-center justify-center min-w-[38px] h-[38px] px-2 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-semibold tabular-nums hover:bg-slate-50 hover:text-slate-900 hover:border-slate-300 shadow-sm transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a data-ajax-page href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page" class="inline-flex items-center justify-center px-3 py-1.5 min-h-[38px] text-xs font-semibold rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 hover:text-slate-900 hover:border-slate-400 shadow-sm transition">
                    <span>Next</span>
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="Next page" class="inline-flex items-center justify-center px-3 py-1.5 min-h-[38px] text-xs font-semibold rounded-lg border border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed">
                    <span>Next</span>
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
